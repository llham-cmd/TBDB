<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Transaction;

class PemesananController extends Controller
{
    /**
     * Pastikan hanya pemilik akun (jika login) atau tamu pembuat pesanan
     * (via session guest_orders) yang bisa mengakses rincian/pembayaran.
     */
    private function cekAksesPesanan($pesanan): void
    {
        if ($pesanan->ID_User !== null) {
            if ($pesanan->ID_User != session('user_id')) {
                abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
            }
        } else {
            $guestOrders = session('guest_orders', []);
            if (!in_array($pesanan->ID_Pemesanan, $guestOrders)) {
                abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
            }
        }
    }

    /**
     * Ambil daftar tanggal libur/diblokir dari tabel jadwal (SRS)
     * atau fallback ke jadwal_libur jika tabel tersebut yang digunakan.
     */
    private function getTanggalLibur(): array
    {
        if (Schema::hasTable('jadwal')) {
            return DB::table('jadwal')
                ->where('Status', 'blokir')
                ->pluck('Tanggal')
                ->toArray();
        }

        if (Schema::hasTable('jadwal_libur')) {
            return DB::table('jadwal_libur')
                ->pluck('Tanggal')
                ->toArray();
        }

        return [];
    }

    /**
     * Cek apakah suatu tanggal sedang libur/diblokir oleh Admin.
     */
    private function isTanggalLibur(string $tanggal): bool
    {
        if (Schema::hasTable('jadwal')) {
            return DB::table('jadwal')
                ->where('Tanggal', $tanggal)
                ->where('Status', 'blokir')
                ->exists();
        }

        if (Schema::hasTable('jadwal_libur')) {
            return DB::table('jadwal_libur')
                ->where('Tanggal', $tanggal)
                ->exists();
        }

        return false;
    }

    public function create($id)
    {
        $paket = Paket::findOrFail($id);

        // Ambil tanggal yang sudah dibooking (selain Dibatalkan & Kadaluarsa/Gagal)
        $tanggalBooked = DB::table('pemesanan')
            ->whereNotIn('Status_Pembayaran', ['Dibatalkan', 'Kadaluarsa/Gagal'])
            ->pluck('Tanggal_Pemotretan')
            ->toArray();

        // Ambil tanggal libur/diblokir oleh Admin
        $tanggalLibur = $this->getTanggalLibur();

        $daftarVoucher = collect();
        $userId = session('user_id');

        if ($userId && Schema::hasTable('klaim_voucher')) {
            $daftarVoucher = DB::table('klaim_voucher')
                ->join('voucher', 'klaim_voucher.ID_Voucher', '=', 'voucher.ID_Voucher')
                ->where('klaim_voucher.ID_User', $userId)
                ->where('klaim_voucher.Status_Terpakai', 0)
                ->where('voucher.Status_Aktif', 1)
                ->select(
                    'klaim_voucher.ID_Klaim',
                    'voucher.ID_Voucher',
                    'voucher.Nama_Voucher',
                    'voucher.Nominal_Diskon'
                )
                ->get();
        }

        return view('customer.formulir-pemesanan', compact(
            'paket',
            'tanggalBooked',
            'tanggalLibur',
            'daftarVoucher'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ID_Paket'           => 'required|exists:paket,ID_Paket',
            'Tanggal_Pemotretan' => 'required|date|after_or_equal:' . now()->addDays(7)->toDateString(),
            'Jam_Pemotretan'     => 'required',
            'Lokasi_Pemotretan'  => 'required|string|max:255',
            'Catatan'            => 'nullable|string',
            'ID_Voucher'         => 'nullable|integer',
        ]);

        // Cek apakah tanggal diblokir/libur oleh admin
        if ($this->isTanggalLibur($request->Tanggal_Pemotretan)) {
            return back()
                ->withInput()
                ->withErrors(['Tanggal_Pemotretan' => 'Maaf, tanggal tersebut sedang libur/diblokir oleh admin. Silakan pilih tanggal lain.']);
        }

        // Cek apakah tanggal sudah dibooking
        $isBooked = DB::table('pemesanan')
            ->where('Tanggal_Pemotretan', $request->Tanggal_Pemotretan)
            ->whereNotIn('Status_Pembayaran', ['Dibatalkan', 'Kadaluarsa/Gagal'])
            ->exists();

        if ($isBooked) {
            return back()
                ->withInput()
                ->withErrors(['Tanggal_Pemotretan' => 'Maaf, tanggal tersebut sudah dibooking. Silakan pilih tanggal lain.']);
        }

        $paket  = Paket::findOrFail($request->ID_Paket);
        $userId = session('user_id'); // null jika guest booking

        // Hitung potongan harga jika user memakai voucher yang sudah diklaim
        $totalHarga       = $paket->Harga;
        $idVoucherDipakai = null;
        $idKlaimDipakai   = null;

        if ($userId && $request->filled('ID_Voucher') && Schema::hasTable('klaim_voucher')) {
            $klaim = DB::table('klaim_voucher')
                ->join('voucher', 'klaim_voucher.ID_Voucher', '=', 'voucher.ID_Voucher')
                ->where('klaim_voucher.ID_User', $userId)
                ->where('klaim_voucher.ID_Voucher', $request->ID_Voucher)
                ->where('klaim_voucher.Status_Terpakai', 0)
                ->where('voucher.Status_Aktif', 1)
                ->select('klaim_voucher.ID_Klaim', 'voucher.ID_Voucher', 'voucher.Nominal_Diskon')
                ->first();

            if ($klaim) {
                $idVoucherDipakai = $klaim->ID_Voucher;
                $idKlaimDipakai   = $klaim->ID_Klaim;
                $totalHarga       = max(0, $paket->Harga - $klaim->Nominal_Diskon);
            }
        }

        // Buat Kode Booking unik (contoh: TIF-20261224-ABCD)
        $kodeBooking = 'TIF-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        // Simpan ke tabel pemesanan
        $idPemesanan = DB::table('pemesanan')->insertGetId([
            'Kode_Booking'       => $kodeBooking,
            'ID_User'            => $userId,
            'ID_Paket'           => $paket->ID_Paket,
            'ID_Voucher'         => $idVoucherDipakai,
            'Tanggal_Pemotretan' => $request->Tanggal_Pemotretan,
            'Jam_Pemotretan'     => $request->Jam_Pemotretan,
            'Lokasi'             => $request->Lokasi_Pemotretan,
            'Catatan'            => $request->Catatan,
            'Total_Harga'        => $totalHarga,
            'Status_Pembayaran'  => 'Menunggu Pembayaran',
            'Status_Pengerjaan'  => 'Menunggu Konfirmasi',
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        // Tandai klaim voucher sudah terpakai
        if ($idKlaimDipakai) {
            DB::table('klaim_voucher')
                ->where('ID_Klaim', $idKlaimDipakai)
                ->update([
                    'Status_Terpakai' => 1,
                    'updated_at'      => now(),
                ]);
        }

        // Jika tamu (belum login), simpan ID pesanan ke session agar tetap bisa buka rincian & bayar
        if (!$userId) {
            session()->push('guest_orders', $idPemesanan);
        }

        return redirect()->route('pemesanan.show', $idPemesanan)
            ->with('success', "Pesanan berhasil dibuat! Kode Booking: {$kodeBooking}");
    }

    public function show($id)
    {
        $pesanan = DB::table('pemesanan')
            ->join('paket', 'pemesanan.ID_Paket', '=', 'paket.ID_Paket')
            ->where('pemesanan.ID_Pemesanan', $id)
            ->select(
                'pemesanan.*',
                'paket.Nama_Paket',
                'paket.Harga as Harga_Paket'
            )
            ->first();

        abort_if(!$pesanan, 404, 'Data pesanan tidak ditemukan.');
        $this->cekAksesPesanan($pesanan);

        // Hitung diskon otomatis dari selisih harga paket dan total harga
        $diskon = max(0, $pesanan->Harga_Paket - $pesanan->Total_Harga);

        return view('customer.rincian-pesanan', compact('pesanan', 'diskon'));
    }

    private function initMidtrans(): void
    {
        MidtransConfig::$serverKey    = (string) config('midtrans.server_key');
        MidtransConfig::$isProduction = (bool) config('midtrans.is_production', false);
        MidtransConfig::$isSanitized  = (bool) config('midtrans.is_sanitized', true);
        MidtransConfig::$is3ds        = (bool) config('midtrans.is_3ds', true);
    }

    public function bayar($id)
    {
        $pesanan = DB::table('pemesanan')
            ->join('paket', 'pemesanan.ID_Paket', '=', 'paket.ID_Paket')
            ->leftJoin('users', 'pemesanan.ID_User', '=', 'users.ID_User')
            ->where('pemesanan.ID_Pemesanan', $id)
            ->select(
                'pemesanan.*',
                'paket.Nama_Paket',
                'users.Nama as Nama_Pelanggan',
                'users.Email as Email_Pelanggan',
                'users.No_HP as No_HP_Pelanggan'
            )
            ->first();

        abort_if(!$pesanan, 404, 'Data pesanan tidak ditemukan.');
        $this->cekAksesPesanan($pesanan);

        if ($pesanan->Status_Pembayaran === 'Lunas') {
            return redirect()->route('pemesanan.show', $id)
                ->with('success', 'Pesanan ini sudah Lunas.');
        }

        $grossAmount = (int) round($pesanan->Total_Harga);
        if ($grossAmount < 1) {
            return redirect()->route('pemesanan.show', $id)
                ->with('error', 'Nominal tagihan tidak valid untuk transaksi Midtrans.');
        }

        $pembayaran = DB::table('pembayaran')
            ->where('ID_Pemesanan', $id)
            ->first();

        // Pakai ulang Snap Token jika masih pending & nominal sama
        $statusGagal = ['expire', 'cancel', 'deny', 'failure'];
        if (
            $pembayaran &&
            !empty($pembayaran->Snap_Token) &&
            !in_array($pembayaran->Status, $statusGagal, true) &&
            (int) round($pembayaran->Gross_Amount) === $grossAmount
        ) {
            $snapToken = $pembayaran->Snap_Token;
            $orderId   = $pembayaran->Midtrans_Order_ID;
        } else {
            $this->initMidtrans();

            $orderId = $pesanan->Kode_Booking . '-' . time();

            $customerDetails = [
                'first_name' => $pesanan->Nama_Pelanggan ?: 'Customer Taman Indah',
            ];
            if (!empty($pesanan->Email_Pelanggan)) {
                $customerDetails['email'] = $pesanan->Email_Pelanggan;
            }
            if (!empty($pesanan->No_HP_Pelanggan)) {
                $customerDetails['phone'] = $pesanan->No_HP_Pelanggan;
            }

            $params = [
                'transaction_details' => [
                    'order_id'     => $orderId,
                    'gross_amount' => $grossAmount,
                ],
                'item_details' => [
                    [
                        'id'       => 'PKT-' . $pesanan->ID_Paket,
                        'price'    => $grossAmount,
                        'quantity' => 1,
                        'name'     => Str::limit($pesanan->Nama_Paket, 50, ''),
                    ],
                ],
                'customer_details' => $customerDetails,
            ];

            try {
                $snapToken = Snap::getSnapToken($params);
            } catch (\Throwable $e) {
                Log::error('Midtrans Snap Token error: ' . $e->getMessage());
                return redirect()->route('pemesanan.show', $id)
                    ->with('error', 'Gagal terhubung ke layanan pembayaran Midtrans. Silakan coba lagi.');
            }

            DB::table('pembayaran')->updateOrInsert(
                ['ID_Pemesanan' => $id],
                [
                    'Midtrans_Order_ID' => $orderId,
                    'Snap_Token'        => $snapToken,
                    'Metode_Pembayaran' => null,
                    'Gross_Amount'      => $grossAmount,
                    'Status'            => 'pending',
                    'Waktu_Bayar'       => null,
                    'updated_at'        => now(),
                    'created_at'        => $pembayaran?->created_at ?? now(),
                ]
            );
        }

        return view('customer.pembayaran', compact('pesanan', 'snapToken', 'orderId'));
    }

    public function cekStatus($id)
    {
        $pesanan = DB::table('pemesanan')->where('ID_Pemesanan', $id)->first();
        abort_if(!$pesanan, 404, 'Data pesanan tidak ditemukan.');
        $this->cekAksesPesanan($pesanan);

        $pembayaran = DB::table('pembayaran')->where('ID_Pemesanan', $id)->first();
        if (!$pembayaran) {
            return redirect()->route('pemesanan.show', $id);
        }

        try {
            $this->initMidtrans();
            $status  = Transaction::status($pembayaran->Midtrans_Order_ID);
            $payload = json_decode(json_encode($status), true) ?: [];

            $poinDidapat = $this->terapkanStatusMidtrans($pembayaran, $payload);

            if ($poinDidapat > 0) {
                return redirect()->route('pemesanan.show', $id)
                    ->with('success', "Pembayaran terverifikasi Lunas! Anda mendapatkan +{$poinDidapat} poin loyalitas.");
            }
        } catch (\Throwable $e) {
            Log::warning('Cek status Midtrans gagal: ' . $e->getMessage());
        }

        return redirect()->route('pemesanan.show', $id)
            ->with('success', 'Status pembayaran sedang diperbarui dari Midtrans.');
    }

    public function webhook(Request $request)
    {
        $payload     = $request->all();
        $orderId     = (string) ($payload['order_id'] ?? '');
        $statusCode  = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signature   = (string) ($payload['signature_key'] ?? '');
        $serverKey   = (string) config('midtrans.server_key');

        if ($serverKey === '' || $orderId === '' || $signature === '') {
            return response()->json(['message' => 'Payload tidak lengkap'], 400);
        }

        // Verifikasi signature SHA-512 asli dari Midtrans
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $pembayaran = DB::table('pembayaran')
            ->where('Midtrans_Order_ID', $orderId)
            ->first();

        if (!$pembayaran) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        if (abs((float) $grossAmount - (float) $pembayaran->Gross_Amount) > 0.01) {
            return response()->json(['message' => 'Nominal tidak sesuai'], 422);
        }

        $this->terapkanStatusMidtrans($pembayaran, $payload);

        return response()->json(['message' => 'OK']);
    }

    private function terapkanStatusMidtrans($pembayaran, array $payload): int
    {
        $trxStatus   = $payload['transaction_status'] ?? 'pending';
        $fraudStatus = $payload['fraud_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? null;

        // Format nama metode agar rapi di invoice
        $metode = $paymentType;
        if ($paymentType === 'bank_transfer' && !empty($payload['va_numbers'][0]['bank'])) {
            $metode = 'VA ' . strtoupper($payload['va_numbers'][0]['bank']);
        } elseif ($paymentType === 'echannel') {
            $metode = 'Mandiri Bill';
        } elseif ($paymentType === 'qris') {
            $metode = 'QRIS';
        } elseif ($paymentType) {
            $metode = strtoupper(str_replace('_', ' ', $paymentType));
        }

        $statusPembayaranBaru = 'Menunggu Pembayaran';
        if ($trxStatus === 'settlement' || ($trxStatus === 'capture' && ($fraudStatus === 'accept' || empty($fraudStatus)))) {
            $statusPembayaranBaru = 'Lunas';
        } elseif (in_array($trxStatus, ['deny', 'expire', 'cancel', 'failure'], true)) {
            $statusPembayaranBaru = 'Kadaluarsa/Gagal';
        }

        $poinDidapat = 0;

        DB::transaction(function () use ($pembayaran, $trxStatus, $metode, $payload, $statusPembayaranBaru, &$poinDidapat) {
            $pesanan = DB::table('pemesanan')
                ->where('ID_Pemesanan', $pembayaran->ID_Pemesanan)
                ->lockForUpdate()
                ->first();

            if (!$pesanan) {
                return;
            }

            // Jangan timpa pesanan yang sudah Lunas dengan status lama/pending
            if ($pesanan->Status_Pembayaran === 'Lunas' && $statusPembayaranBaru !== 'Lunas') {
                return;
            }

            $belumLunas = $pesanan->Status_Pembayaran !== 'Lunas';

            DB::table('pembayaran')
                ->where('ID_Pembayaran', $pembayaran->ID_Pembayaran)
                ->update([
                    'Metode_Pembayaran' => $metode ? Str::limit($metode, 50, '') : $pembayaran->Metode_Pembayaran,
                    'Status'            => $trxStatus,
                    'Waktu_Bayar'       => $statusPembayaranBaru === 'Lunas'
                        ? ($payload['settlement_time'] ?? $payload['transaction_time'] ?? now())
                        : $pembayaran->Waktu_Bayar,
                    'updated_at'        => now(),
                ]);

            DB::table('pemesanan')
                ->where('ID_Pemesanan', $pesanan->ID_Pemesanan)
                ->update([
                    'Status_Pembayaran' => $statusPembayaranBaru,
                    'updated_at'        => now(),
                ]);

            // Tambah poin loyalitas 1x saja saat berubah menjadi Lunas
            if ($belumLunas && $statusPembayaranBaru === 'Lunas' && $pesanan->ID_User !== null) {
                $poinDidapat = (int) floor($pesanan->Total_Harga / 100000) * 10;
                if ($poinDidapat > 0) {
                    DB::table('users')
                        ->where('ID_User', $pesanan->ID_User)
                        ->increment('Poin_Loyalitas', $poinDidapat);
                }
            }
        });

        return $poinDidapat;
    }

    public function invoice($id)
    {
        $pesanan = DB::table('pemesanan')
            ->join('paket', 'pemesanan.ID_Paket', '=', 'paket.ID_Paket')
            ->leftJoin('users', 'pemesanan.ID_User', '=', 'users.ID_User')
            ->leftJoin('voucher', 'pemesanan.ID_Voucher', '=', 'voucher.ID_Voucher')
            ->leftJoin('pembayaran', 'pemesanan.ID_Pemesanan', '=', 'pembayaran.ID_Pemesanan')
            ->where('pemesanan.ID_Pemesanan', $id)
            ->select(
                'pemesanan.*',
                'paket.Nama_Paket',
                'paket.Harga as Harga_Paket',
                'users.Nama as Nama_Pelanggan',
                'voucher.Nama_Voucher',
                'pembayaran.Metode_Pembayaran',
                'pembayaran.Waktu_Bayar'
            )
            ->first();

        abort_if(!$pesanan, 404, 'Data pesanan tidak ditemukan.');
        $this->cekAksesPesanan($pesanan);

        // Hitung diskon otomatis dari selisih harga paket dan total harga
        $diskon = max(0, $pesanan->Harga_Paket - $pesanan->Total_Harga);

        // Nomor invoice otomatis berdasarkan ID & tahun (contoh: INV-2026-0001)
        $noInvoice = 'INV-' . date('Y', strtotime($pesanan->created_at)) . '-' . str_pad($pesanan->ID_Pemesanan, 4, '0', STR_PAD_LEFT);

        return view('customer.invoice', compact('pesanan', 'diskon', 'noInvoice'));
    }

    public function riwayat(Request $request)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $search = $request->query('q');

        $query = DB::table('pemesanan')
            ->join('paket', 'pemesanan.ID_Paket', '=', 'paket.ID_Paket')
            ->where('pemesanan.ID_User', $userId)
            ->select('pemesanan.*', 'paket.Nama_Paket')
            ->orderByDesc('pemesanan.created_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('pemesanan.Kode_Booking', 'like', "%{$search}%")
                    ->orWhere('paket.Nama_Paket', 'like', "%{$search}%");
            });
        }

        $riwayat = $query->get();

        return view('customer.riwayat-pesanan', compact('riwayat', 'search'));
    }
}
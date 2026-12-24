<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Paket;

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

    public function create($id)
    {
        $paket = Paket::findOrFail($id);

        // Ambil tanggal yang sudah dibooking (selain Dibatalkan)
        $tanggalBooked = DB::table('pemesanan')
            ->where('Status_Pembayaran', '!=', 'Dibatalkan')
            ->pluck('Tanggal_Pemotretan')
            ->toArray();

        // Ambil tanggal libur/diblokir oleh Admin
        $tanggalLibur = DB::table('jadwal_libur')
            ->pluck('Tanggal')
            ->toArray();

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
        $isLibur = DB::table('jadwal_libur')
            ->where('Tanggal', $request->Tanggal_Pemotretan)
            ->exists();

        if ($isLibur) {
            return back()
                ->withInput()
                ->withErrors(['Tanggal_Pemotretan' => 'Maaf, tanggal tersebut sedang libur/diblokir oleh admin. Silakan pilih tanggal lain.']);
        }

        // Cek apakah tanggal sudah dibooking
        $isBooked = DB::table('pemesanan')
            ->where('Tanggal_Pemotretan', $request->Tanggal_Pemotretan)
            ->where('Status_Pembayaran', '!=', 'Dibatalkan')
            ->exists();

        if ($isBooked) {
            return back()
                ->withInput()
                ->withErrors(['Tanggal_Pemotretan' => 'Maaf, tanggal tersebut sudah dibooking. Silakan pilih tanggal lain.']);
        }

        $paket = Paket::findOrFail($request->ID_Paket);
        $userId = session('user_id'); // null jika guest booking

        // Hitung potongan harga jika user memakai voucher yang sudah diklaim
        $totalHarga       = $paket->Harga;
        $idVoucherDipakai = null;
        $idKlaimDipakai   = null;

        if ($userId && $request->filled('ID_Voucher')) {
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

        // Buat Kode Booking unik (contoh: TIF-20261222-ABCD)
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

    public function bayar($id)
    {
        $pesanan = DB::table('pemesanan')
            ->where('ID_Pemesanan', $id)
            ->first();

        abort_if(!$pesanan, 404, 'Data pesanan tidak ditemukan.');
        $this->cekAksesPesanan($pesanan);

        return view('customer.pembayaran', compact('pesanan'));
    }

    public function prosesBayar(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'required|in:QRIS,Virtual Account,E-Wallet',
        ]);

        $pesanan = DB::table('pemesanan')
            ->where('ID_Pemesanan', $id)
            ->first();

        abort_if(!$pesanan, 404, 'Data pesanan tidak ditemukan.');
        $this->cekAksesPesanan($pesanan);

        // Cek apakah sebelumnya belum Lunas agar poin tidak double-increment
        $belumLunas = $pesanan->Status_Pembayaran !== 'Lunas';

        // 1. Update status pembayaran menjadi Lunas
        DB::table('pemesanan')
            ->where('ID_Pemesanan', $id)
            ->update([
                'Status_Pembayaran' => 'Lunas',
                'updated_at'        => now(),
            ]);

        // 2. Tambah poin loyalitas otomatis (Rp 100.000 = 10 poin) hanya jika user login / punya ID_User
        $poinDidapat = 0;
        if ($belumLunas && $pesanan->ID_User !== null) {
            $poinDidapat = (int) floor($pesanan->Total_Harga / 100000) * 10;

            if ($poinDidapat > 0) {
                DB::table('users')
                    ->where('ID_User', $pesanan->ID_User)
                    ->increment('Poin_Loyalitas', $poinDidapat);
            }
        }

        $pesanPoin = $poinDidapat > 0 ? " Anda mendapatkan +{$poinDidapat} poin loyalitas." : '';

        return redirect()->route('pemesanan.show', $id)
            ->with('success', "Pembayaran via {$request->metode_pembayaran} berhasil diverifikasi. Status pesanan kini Lunas!{$pesanPoin}");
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

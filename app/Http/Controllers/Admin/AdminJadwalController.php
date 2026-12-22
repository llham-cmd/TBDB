<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminJadwalController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->query('bulan', now()->month);
        $tahun = (int) $request->query('tahun', now()->year);

        $tanggalAwal = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $tanggalAkhir = $tanggalAwal->copy()->endOfMonth();

        // Ambil pesanan aktif di bulan ini
        $pesananBulan = DB::table('pemesanan')
            ->join('users', 'pemesanan.ID_User', '=', 'users.ID_User')
            ->join('paket', 'pemesanan.ID_Paket', '=', 'paket.ID_Paket')
            ->whereBetween('pemesanan.Tanggal_Pemotretan', [
                $tanggalAwal->toDateString(),
                $tanggalAkhir->toDateString(),
            ])
            ->where('pemesanan.Status_Pembayaran', '!=', 'Dibatalkan')
            ->select(
                'pemesanan.Tanggal_Pemotretan',
                'pemesanan.Kode_Booking',
                'pemesanan.Jam_Pemotretan',
                'pemesanan.Lokasi',
                'users.Nama as Nama_Customer',
                'paket.Nama_Paket'
            )
            ->get()
            ->groupBy('Tanggal_Pemotretan');

        // Ambil tanggal libur/diblokir di bulan ini
        $tanggalLibur = DB::table('jadwal_libur')
            ->whereBetween('Tanggal', [
                $tanggalAwal->toDateString(),
                $tanggalAkhir->toDateString(),
            ])
            ->pluck('Keterangan', 'Tanggal')
            ->toArray();

        $prevMonth = $tanggalAwal->copy()->subMonth();
        $nextMonth = $tanggalAwal->copy()->addMonth();

        return view('admin.jadwal.index', compact(
            'tanggalAwal',
            'tanggalAkhir',
            'pesananBulan',
            'tanggalLibur',
            'bulan',
            'tahun',
            'prevMonth',
            'nextMonth'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'status'  => 'required|in:tersedia,libur',
            'keterangan' => 'nullable|string|max:255',
        ]);

        if ($request->status === 'libur') {
            DB::table('jadwal_libur')->updateOrInsert(
                ['Tanggal' => $request->tanggal],
                [
                    'Keterangan' => $request->keterangan ?? 'Libur / Diblokir Admin',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
            $pesan = 'Tanggal ' . Carbon::parse($request->tanggal)->translatedFormat('d M Y') . ' berhasil diblokir.';
        } else {
            DB::table('jadwal_libur')->where('Tanggal', $request->tanggal)->delete();
            $pesan = 'Tanggal ' . Carbon::parse($request->tanggal)->translatedFormat('d M Y') . ' kembali tersedia.';
        }

        return back()->with('success', $pesan);
    }
}
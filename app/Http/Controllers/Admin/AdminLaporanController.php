<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminLaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai   = $request->query('tanggal_mulai');
        $tanggalSelesai = $request->query('tanggal_selesai');

        $query = DB::table('pemesanan')
            ->join('users', 'pemesanan.ID_User', '=', 'users.ID_User')
            ->join('paket', 'pemesanan.ID_Paket', '=', 'paket.ID_Paket')
            ->select(
                'pemesanan.*',
                'users.Nama as Nama_Customer',
                'paket.Nama_Paket'
            )
            ->where('pemesanan.Status_Pembayaran', 'Lunas');

        if ($tanggalMulai && $tanggalSelesai) {
            $query->whereBetween('pemesanan.Tanggal_Pemotretan', [$tanggalMulai, $tanggalSelesai]);
        }

        $transaksi = $query->orderByDesc('pemesanan.Tanggal_Pemotretan')->get();

        $totalPesanan    = $transaksi->count();
        $totalPendapatan = $transaksi->sum('Total_Harga');

        // Rekap per bulan untuk grafik batang
        $rekapBulan = $transaksi
            ->groupBy(function ($item) {
                return \Carbon\Carbon::parse($item->Tanggal_Pemotretan)->translatedFormat('M Y');
            })
            ->map(function ($group) {
                return $group->sum('Total_Harga');
            });

        $maxPendapatan = $rekapBulan->max() ?: 1;

        return view('admin.laporan.index', compact(
            'transaksi',
            'totalPesanan',
            'totalPendapatan',
            'rekapBulan',
            'maxPendapatan',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }
}
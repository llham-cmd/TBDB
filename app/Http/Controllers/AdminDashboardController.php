<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai   = $request->query('tanggal_mulai');
        $tanggalSelesai = $request->query('tanggal_selesai');

        $baseQuery = DB::table('pemesanan');
        if ($tanggalMulai && $tanggalSelesai) {
            $baseQuery->whereBetween('Tanggal_Pemotretan', [$tanggalMulai, $tanggalSelesai]);
        }

        $totalPesanan       = (clone $baseQuery)->count();
        $totalPendapatan    = (clone $baseQuery)->where('Status_Pembayaran', 'Lunas')->sum('Total_Harga');
        $menungguPembayaran = (clone $baseQuery)->where('Status_Pembayaran', 'Menunggu Pembayaran')->count();

        $pesananMasuk = DB::table('pemesanan')
            ->join('users', 'pemesanan.ID_User', '=', 'users.ID_User')
            ->join('paket', 'pemesanan.ID_Paket', '=', 'paket.ID_Paket')
            ->select(
                'pemesanan.*',
                'users.Nama as Nama_Customer',
                'paket.Nama_Paket'
            )
            ->when($tanggalMulai && $tanggalSelesai, function ($q) use ($tanggalMulai, $tanggalSelesai) {
                $q->whereBetween('pemesanan.Tanggal_Pemotretan', [$tanggalMulai, $tanggalSelesai]);
            })
            ->orderByDesc('pemesanan.created_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalPesanan',
            'totalPendapatan',
            'menungguPembayaran',
            'pesananMasuk',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }
}
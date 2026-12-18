<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPesananController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $query = DB::table('pemesanan')
            ->join('users', 'pemesanan.ID_User', '=', 'users.ID_User')
            ->join('paket', 'pemesanan.ID_Paket', '=', 'paket.ID_Paket')
            ->select(
                'pemesanan.*',
                'users.Nama as Nama_Customer',
                'users.Email as Email_Customer',
                'users.No_HP as No_HP_Customer',
                'paket.Nama_Paket'
            );

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('pemesanan.Kode_Booking', 'like', "%{$search}%")
                  ->orWhere('users.Nama', 'like', "%{$search}%")
                  ->orWhere('paket.Nama_Paket', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('pemesanan.Status_Pembayaran', $status);
        }

        $daftarPesanan = $query->orderByDesc('pemesanan.created_at')->get();

        return view('admin.pesanan.index', compact('daftarPesanan', 'search', 'status'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'Status_Pengerjaan' => 'required|in:Menunggu Konfirmasi,Sesi Pemotretan,Proses Editing,Selesai,Dibatalkan',
            'Status_Pembayaran' => 'nullable|in:Menunggu Pembayaran,Lunas,Dibatalkan',
        ]);

        $dataUpdate = [
            'Status_Pengerjaan' => $request->Status_Pengerjaan,
            'updated_at'        => now(),
        ];

        if ($request->filled('Status_Pembayaran')) {
            $dataUpdate['Status_Pembayaran'] = $request->Status_Pembayaran;
        }

        DB::table('pemesanan')
            ->where('ID_Pemesanan', $id)
            ->update($dataUpdate);

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function batalkan($id)
    {
        DB::table('pemesanan')
            ->where('ID_Pemesanan', $id)
            ->update([
                'Status_Pembayaran' => 'Dibatalkan',
                'Status_Pengerjaan' => 'Dibatalkan',
                'updated_at'        => now(),
            ]);

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
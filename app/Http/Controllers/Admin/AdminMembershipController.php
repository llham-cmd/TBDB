<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminMembershipController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $levels = DB::table('level_membership')->orderBy('Syarat_Poin')->get();
        $vouchers = DB::table('voucher')->orderByDesc('ID_Voucher')->get();

        // Hitung batas poin dari tabel level_membership
        $poinSilver = $levels->firstWhere('Nama_Level', 'Silver')->Syarat_Poin ?? 200;
        $poinGold   = $levels->firstWhere('Nama_Level', 'Gold')->Syarat_Poin ?? 500;

        // Ambil semua customer beserta total transaksi Lunas
        $semuaMember = DB::table('users')
            ->where('Role', 'customer')
            ->leftJoin('pemesanan', function ($join) {
                $join->on('users.ID_User', '=', 'pemesanan.ID_User')
                     ->where('pemesanan.Status_Pembayaran', '=', 'Lunas');
            })
            ->select(
                'users.ID_User',
                'users.Nama',
                'users.Email',
                'users.Poin_Loyalitas',
                DB::raw('COALESCE(SUM(pemesanan.Total_Harga), 0) as Total_Transaksi')
            )
            ->groupBy('users.ID_User', 'users.Nama', 'users.Email', 'users.Poin_Loyalitas')
            ->get()
            ->map(function ($m) use ($poinSilver, $poinGold) {
                if ($m->Poin_Loyalitas >= $poinGold) {
                    $m->Level = 'Gold';
                } elseif ($m->Poin_Loyalitas >= $poinSilver) {
                    $m->Level = 'Silver';
                } else {
                    $m->Level = 'Bronze';
                }
                return $m;
            });

        $totalMember = $semuaMember->count();
        $totalBronze = $semuaMember->where('Level', 'Bronze')->count();
        $totalSilver = $semuaMember->where('Level', 'Silver')->count();
        $totalGold   = $semuaMember->where('Level', 'Gold')->count();

        if ($search) {
            $keyword = strtolower($search);
            $daftarMember = $semuaMember->filter(function ($m) use ($keyword) {
                return str_contains(strtolower($m->Nama), $keyword)
                    || str_contains(strtolower($m->Email), $keyword);
            })->values();
        } else {
            $daftarMember = $semuaMember;
        }

        return view('admin.membership.index', compact(
            'levels',
            'vouchers',
            'daftarMember',
            'totalMember',
            'totalBronze',
            'totalSilver',
            'totalGold',
            'search'
        ));
    }

    public function updateLevel(Request $request, $id)
    {
        $request->validate([
            'Syarat_Poin' => 'required|integer|min:0',
            'Benefit'     => 'required|string|max:255',
        ]);

        DB::table('level_membership')
            ->where('ID_Level', $id)
            ->update([
                'Syarat_Poin' => $request->Syarat_Poin,
                'Benefit'     => $request->Benefit,
                'updated_at'  => now(),
            ]);

        return back()->with('success', 'Pengaturan level membership berhasil diperbarui.');
    }

    public function storeVoucher(Request $request)
    {
        $request->validate([
            'Nama_Voucher'    => 'required|string|max:100',
            'Nominal_Diskon'  => 'required|integer|min:0',
            'Poin_Dibutuhkan' => 'required|integer|min:0',
            'Status_Aktif'    => 'required|boolean',
        ]);

        DB::table('voucher')->insert([
            'Nama_Voucher'    => $request->Nama_Voucher,
            'Nominal_Diskon'  => $request->Nominal_Diskon,
            'Poin_Dibutuhkan' => $request->Poin_Dibutuhkan,
            'Status_Aktif'    => $request->Status_Aktif,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return back()->with('success', 'Voucher diskon berhasil ditambahkan.');
    }

    public function updateVoucher(Request $request, $id)
    {
        $request->validate([
            'Nama_Voucher'    => 'required|string|max:100',
            'Nominal_Diskon'  => 'required|integer|min:0',
            'Poin_Dibutuhkan' => 'required|integer|min:0',
            'Status_Aktif'    => 'required|boolean',
        ]);

        DB::table('voucher')
            ->where('ID_Voucher', $id)
            ->update([
                'Nama_Voucher'    => $request->Nama_Voucher,
                'Nominal_Diskon'  => $request->Nominal_Diskon,
                'Poin_Dibutuhkan' => $request->Poin_Dibutuhkan,
                'Status_Aktif'    => $request->Status_Aktif,
                'updated_at'      => now(),
            ]);

        return back()->with('success', 'Voucher diskon berhasil diperbarui.');
    }

    public function destroyVoucher($id)
    {
        DB::table('voucher')->where('ID_Voucher', $id)->delete();

        return back()->with('success', 'Voucher diskon berhasil dihapus.');
    }

    public function updatePoin(Request $request, $id)
    {
        $request->validate([
            'Poin_Loyalitas' => 'required|integer|min:0',
        ]);

        DB::table('users')
            ->where('ID_User', $id)
            ->update([
                'Poin_Loyalitas' => $request->Poin_Loyalitas,
                'updated_at'     => now(),
            ]);

        return back()->with('success', 'Poin member berhasil diperbarui.');
    }
}
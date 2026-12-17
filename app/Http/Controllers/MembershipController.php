<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MembershipController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Fallback data sementara jika user belum login
        $level      = $user->Tipe_Membership ?? 'Bronze';
        $poin       = (int) ($user->Poin_Loyalitas ?? 0);
        $totalTrx   = 0;

        if ($user) {
            $totalTrx = DB::table('pemesanan')
                ->where('ID_User', $user->ID_User ?? $user->id)
                ->where('Status_Pembayaran', 'Lunas')
                ->sum('Total_Harga');
        }

        // Ambil daftar voucher jika tabel voucher sudah ada
        $vouchers = collect();
        if (Schema::hasTable('voucher')) {
            $vouchers = DB::table('voucher')->get();
        }

        return view('customer.membership', compact('user', 'level', 'poin', 'totalTrx', 'vouchers'));
    }

    public function daftar()
    {
        $user = Auth::user();
        return view('customer.membership-daftar', compact('user'));
    }

    public function storeDaftar(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:100',
            'email'  => 'required|email',
            'no_hp'  => 'required|digits_between:10,15',
            'setuju' => 'accepted',
        ], [
            'no_hp.digits_between' => 'Nomor WhatsApp harus 10 sampai 15 digit.',
            'setuju.accepted'      => 'Anda wajib menyetujui syarat dan ketentuan keanggotaan.',
        ]);

        // Jika user sedang login & tabel user punya kolom Tipe_Membership
        $user = Auth::user();
        if ($user && Schema::hasColumn('user', 'Tipe_Membership')) {
            DB::table('user')
                ->where('ID_User', $user->ID_User ?? $user->id)
                ->update([
                    'Nama'            => $request->nama,
                    'No_HP'           => $request->no_hp,
                    'Tipe_Membership' => 'Bronze',
                ]);
        }

        return redirect()->route('membership.index')
            ->with('success', 'Selamat! Anda berhasil terdaftar sebagai Member Bronze.');
    }

    public function klaimVoucher($id)
    {
        $user = Auth::user();
        if (!$user) {
            return back()->with('error', 'Silakan login terlebih dahulu untuk mengklaim voucher.');
        }

        if (!Schema::hasTable('voucher')) {
            return back()->with('error', 'Tabel voucher belum tersedia.');
        }

        $voucher = DB::table('voucher')->where('ID_Voucher', $id)->first();
        if (!$voucher) {
            return back()->with('error', 'Voucher tidak ditemukan.');
        }

        $poinUser = (int) ($user->Poin_Loyalitas ?? 0);
        if ($poinUser < $voucher->Poin_Dibutuhkan) {
            return back()->with('error', 'Poin tidak cukup untuk mengklaim voucher ini.');
        }

        // Kurangi poin dan simpan klaim voucher
        DB::transaction(function () use ($user, $voucher) {
            $userId = $user->ID_User ?? $user->id;
            DB::table('user')
                ->where('ID_User', $userId)
                ->decrement('Poin_Loyalitas', $voucher->Poin_Dibutuhkan);

            if (Schema::hasTable('klaim_voucher')) {
                DB::table('klaim_voucher')->insert([
                    'ID_User'        => $userId,
                    'ID_Voucher'     => $voucher->ID_Voucher,
                    'Tanggal_Klaim'  => now()->toDateString(),
                    'Status_Terpakai'=> 0,
                ]);
            }
        });

        return back()->with('success', 'Voucher berhasil diklaim dan siap digunakan saat pemesanan!');
    }
}
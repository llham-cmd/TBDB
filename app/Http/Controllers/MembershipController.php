<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MembershipController extends Controller
{
    public function index()
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()->route('login')->with('success', 'Silakan login terlebih dahulu.');
        }

        $user = DB::table('users')->where('ID_User', $userId)->first();

        // Jika kolom Tipe_Membership kosong/NULL (belum daftar member), arahkan ke halaman daftar
        if (!$user || empty($user->Tipe_Membership)) {
            return redirect()->route('membership.daftar');
        }

        $level    = $user->Tipe_Membership;
        $poin     = (int) ($user->Poin_Loyalitas ?? 0);
        $totalTrx = DB::table('pemesanan')
            ->where('ID_User', $userId)
            ->where('Status_Pembayaran', 'Lunas')
            ->sum('Total_Harga');

        $vouchers = collect();
        if (Schema::hasTable('voucher')) {
            $vouchers = DB::table('voucher')->get();
        }

        return view('customer.membership', compact('user', 'level', 'poin', 'totalTrx', 'vouchers'));
    }

    public function daftar()
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()->route('login')->with('success', 'Silakan login terlebih dahulu.');
        }

        $user = DB::table('users')->where('ID_User', $userId)->first();

        return view('customer.membership-daftar', compact('user'));
    }

    public function storeDaftar(Request $request)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $request->validate([
            'nama'   => 'required|string|max:100',
            'email'  => 'required|email',
            'no_hp'  => 'required|digits_between:10,15',
            'setuju' => 'accepted',
        ], [
            'no_hp.digits_between' => 'Nomor WhatsApp harus 10 sampai 15 digit.',
            'setuju.accepted'      => 'Anda wajib menyetujui syarat dan ketentuan keanggotaan.',
        ]);

        // Daftarkan sebagai level awal Bronze
        DB::table('users')
            ->where('ID_User', $userId)
            ->update([
                'Nama'            => $request->nama,
                'No_HP'           => $request->no_hp,
                'Tipe_Membership' => 'Bronze',
                'updated_at'      => now(),
            ]);

        return redirect()->route('membership.index')
            ->with('success', 'Selamat! Anda berhasil terdaftar sebagai Member Bronze.');
    }

    public function klaimVoucher($id)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        if (!Schema::hasTable('voucher')) {
            return back()->with('error', 'Tabel voucher belum tersedia.');
        }

        $user    = DB::table('users')->where('ID_User', $userId)->first();
        $voucher = DB::table('voucher')->where('ID_Voucher', $id)->first();

        if (!$voucher) {
            return back()->with('error', 'Voucher tidak ditemukan.');
        }

        $poinUser = (int) ($user->Poin_Loyalitas ?? 0);
        if ($poinUser < $voucher->Poin_Dibutuhkan) {
            return back()->with('error', 'Poin tidak cukup untuk mengklaim voucher ini.');
        }

        DB::transaction(function () use ($userId, $voucher) {
            DB::table('users')
                ->where('ID_User', $userId)
                ->decrement('Poin_Loyalitas', $voucher->Poin_Dibutuhkan);

            if (Schema::hasTable('klaim_voucher')) {
                DB::table('klaim_voucher')->insert([
                    'ID_User'         => $userId,
                    'ID_Voucher'      => $voucher->ID_Voucher,
                    'Tanggal_Klaim'   => now()->toDateString(),
                    'Status_Terpakai' => 0,
                ]);
            }
        });

        return back()->with('success', 'Voucher berhasil diklaim dan siap digunakan saat pemesanan!');
    }
}
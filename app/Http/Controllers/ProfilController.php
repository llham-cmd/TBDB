<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = DB::table('users')->where('ID_User', $userId)->first();
        abort_if(!$user, 404, 'Akun tidak ditemukan.');

        return view('customer.profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $request->validate([
            'Nama'   => 'required|string|max:100',
            'No_HP'  => 'required|string|min:10|max:15',
            'Alamat' => 'nullable|string|max:255',
        ]);

        DB::table('users')
            ->where('ID_User', $userId)
            ->update([
                'Nama'       => $request->Nama,
                'No_HP'      => $request->No_HP,
                'Alamat'     => $request->Alamat,
                'updated_at' => now(),
            ]);

        session(['user_name' => $request->Nama]);

        return back()->with('success', 'Data diri berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $userId = session('user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = DB::table('users')->where('ID_User', $userId)->first();

        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:8|confirmed',
        ], [
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password_baru.min'       => 'Password baru minimal 8 karakter.',
        ]);

        if (!Hash::check($request->password_lama, $user->Password)) {
            return back()->withErrors(['password_lama' => 'Password lama salah']);
        }

        DB::table('users')
            ->where('ID_User', $userId)
            ->update([
                'Password'   => Hash::make($request->password_baru),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
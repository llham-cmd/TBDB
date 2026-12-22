<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminProfilController extends Controller
{
    public function index()
    {
        $userId = session('user_id');
        $admin = DB::table('users')->where('ID_User', $userId)->first();

        abort_if(!$admin, 404, 'Akun admin tidak ditemukan.');

        return view('admin.profil.index', compact('admin'));
    }

    public function updateProfil(Request $request)
    {
        $userId = session('user_id');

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

        // Perbarui nama di session agar sidebar/header ikut berubah
        session(['user_name' => $request->Nama]);

        return back()->with('success', 'Data diri admin berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $userId = session('user_id');
        $admin = DB::table('users')->where('ID_User', $userId)->first();

        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:8|confirmed',
        ], [
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password_baru.min'       => 'Password baru minimal 8 karakter.',
        ]);

        if (!Hash::check($request->password_lama, $admin->Password)) {
            return back()->withErrors(['password_lama' => 'Password lama salah']);
        }

        DB::table('users')
            ->where('ID_User', $userId)
            ->update([
                'Password'   => Hash::make($request->password_baru),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Password akun admin berhasil diperbarui.');
    }
}
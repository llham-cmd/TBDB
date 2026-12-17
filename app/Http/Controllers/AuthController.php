<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Cari user berdasarkan kolom Email di tabel user
        $user = DB::table('users')->where('Email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->Password)) {
            // Simpan session login manual agar aman dengan struktur tabel custom
            session([
                'user_id'   => $user->ID_User,
                'user_nama' => $user->Nama,
                'user_role' => $user->Role,
            ]);

            if (strtolower($user->Role) === 'admin') {
                return redirect()->route('admin.paket.index');
            }

            return redirect()->route('home');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|unique:user,Email',
            'no_hp'    => 'required|digits_between:10,15',
            'password' => [
                'required',
                'min:8',
                'regex:/[a-zA-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/',
            ],
        ], [
            'email.unique'         => 'Email sudah digunakan.',
            'no_hp.digits_between' => 'Nomor WhatsApp harus 10 sampai 15 digit.',
            'password.min'         => 'Password minimal 8 karakter.',
            'password.regex'       => 'Password wajib kombinasi huruf, angka, dan karakter khusus.',
        ]);

        DB::table('users')->insert([
            'Nama'            => $request->nama,
            'Email'           => $request->email,
            'No_HP'           => $request->no_hp,
            'Password'        => Hash::make($request->password),
            'Role'            => 'Customer',
            'Tipe_Membership' => null, // NULL = belum daftar membership
            'Poin_Loyalitas'  => 0,
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan masuk dengan akun Anda.');
    }

    public function logout()
    {
        session()->forget(['user_id', 'user_nama', 'user_role']);
        return redirect()->route('login');
    }
}
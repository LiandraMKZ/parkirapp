<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
public function loginForm()
{
    return view('auth.login');
}

public function registerForm()
{
    return view('auth.register');
}

public function registerProcess(Request $request)
{
    $request->validate([
        'nama_lengkap' => 'required|string|max:100',
        'username' => 'required|string|max:50|unique:tb_user,username',
        'password' => 'required|string|min:6|confirmed',
        'role' => 'required|in:owner,petugas'
    ]);

    DB::table('tb_user')->insert([
        'nama_lengkap' => $request->nama_lengkap,
        'username' => $request->username,
        'password' => Hash::make($request->password),
        'role' => $request->role,
        'status_aktif' => 1,
    ]);

    return redirect('/login')->with('success', 'Registrasi berhasil. Silakan login.');
}

public function loginProcess(Request $request)
{
    $user = DB::table('tb_user')
        ->where('username', $request->username)
        ->first();

    if (!$user) {
        return back()->with('error', 'Username tidak ditemukan');
    }

    if (!Hash::check($request->password, $user->password)) {
        return back()->with('error', 'Password salah');
    }

    if ($user->status_aktif != 1) {
        return back()->with('error', 'Akun tidak aktif');
    }

    // SIMPAN SESSION
    Session::put('login', true);
    Session::put('id_user', $user->id_user);
    Session::put('nama', $user->nama_lengkap);
    Session::put('role', $user->role);

    // SIMPAN LOG AKTIVITAS
    DB::table('tb_log_aktivitas')->insert([
        'id_user' => $user->id_user,
        'aktivitas' => 'Login ke sistem',
        'waktu_aktivitas' => now()
    ]);

    // REDIRECT SESUAI ROLE
    if ($user->role == 'admin') {
        return redirect('/admin/dashboard');
    } elseif ($user->role == 'petugas') {
        return redirect('/petugas/dashboard');
    } else {
        return redirect('/owner/dashboard');
    }

    }

    public function logout()
    {
        Session::flush();
        return redirect('/login');
    }
}

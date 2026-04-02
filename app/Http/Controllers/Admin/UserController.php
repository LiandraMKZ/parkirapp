<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = DB::table('tb_user')->get();
        return view('dashboard.users.index', compact('users'));
    }

    public function create()
    {
        return view('dashboard.users.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:tb_user,username',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,petugas,owner'
        ]);

        DB::table('tb_user')->insert([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status_aktif' => $request->has('status_aktif') ? 1 : 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil dibuat');
    }

    public function edit($id)
    {
        $user = DB::table('tb_user')->where('id_user', $id)->first();
        if (!$user) return redirect()->route('users.index')->with('error', 'User tidak ditemukan');
        return view('dashboard.users.form', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username' => 'required|string|max:50',
            'role' => 'required|in:admin,petugas,owner'
        ]);

        $currentUserId = session('id_user');

        $statusAktif = $request->has('status_aktif') ? 1 : 0;

        // Cegah admin menonaktifkan dirinya sendiri
        if ($id == $currentUserId) {
            $statusAktif = 1;
        }

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'role' => $request->role,
            'status_aktif' => $statusAktif,
            'updated_at' => now(),
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:6|confirmed']);
            $data['password'] = Hash::make($request->password);
        }
        

        DB::table('tb_user')->where('id_user', $id)->update($data);

        return redirect()->route('users.index')->with('success', 'User diperbarui');
    }

}

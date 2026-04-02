<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = DB::table('tb_kendaraan')
            ->join('tb_user', 'tb_kendaraan.id_user', '=', 'tb_user.id_user')
            ->select('tb_kendaraan.*', 'tb_user.nama_lengkap')
            ->get();

        return view('dashboard.kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        $users = DB::table('tb_user')->get();
        return view('dashboard.kendaraan.form', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plat_nomor' => 'required|string|max:15',
            'jenis_kendaraan' => 'required|string|max:20',
            'id_user' => 'required|numeric'
        ]);

        DB::table('tb_kendaraan')->insert([
            'plat_nomor' => $request->plat_nomor,
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'warna' => $request->warna,
            'pemilik' => $request->pemilik,
            'id_user' => $request->id_user,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan ditambahkan');
    }

    public function edit($id)
    {
        $kendaraan = DB::table('tb_kendaraan')->where('id_kendaraan', $id)->first();
        if (!$kendaraan) return redirect()->route('kendaraan.index')->with('error', 'Kendaraan tidak ditemukan');
        $users = DB::table('tb_user')->get();
        return view('dashboard.kendaraan.form', compact('kendaraan', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'plat_nomor' => 'required|string|max:15',
            'jenis_kendaraan' => 'required|string|max:20',
            'id_user' => 'required|numeric'
        ]);

        DB::table('tb_kendaraan')->where('id_kendaraan', $id)->update([
            'plat_nomor' => $request->plat_nomor,
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'warna' => $request->warna,
            'pemilik' => $request->pemilik,
            'id_user' => $request->id_user,
            'updated_at' => now(),
        ]);

        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan diperbarui');
    }

    public function destroy($id)
    {
        DB::table('tb_kendaraan')->where('id_kendaraan', $id)->delete();
        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan dihapus');
    }
}

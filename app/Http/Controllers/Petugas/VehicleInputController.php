<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class VehicleInputController extends Controller
{
    public function inputVehicle()
    {
        if (!Session::get('login') || Session::get('role') != 'petugas') {
            return redirect('/login')->with('error', 'Akses ditolak');
        }

        $idUser = Session::get('id_user');
        $areas = DB::table('tb_area_parkir')->get();
        $tarifs = DB::table('tb_tarif')->get();

        return view('dashboard.petugas.input-kendaraan', compact('areas', 'tarifs'));
    }

    public function storeVehicle(Request $request)
    {
        $request->validate([
            'plat_nomor' => 'required|string|max:15',
            'jenis_kendaraan' => 'required|string',
            'id_area' => 'required|numeric',
            'id_tarif' => 'required|numeric',
            'warna' => 'nullable|string',
            'pemilik' => 'nullable|string'
        ]);

        $idUser = Session::get('id_user');

        // Cek apakah kendaraan sudah terdaftar
        $kendaraan = DB::table('tb_kendaraan')
            ->where('plat_nomor', $request->plat_nomor)
            ->first();

        $idKendaraan = null;
        if (!$kendaraan) {
            // Buat kendaraan baru
            $idKendaraan = DB::table('tb_kendaraan')->insertGetId([
                'plat_nomor' => $request->plat_nomor,
                'jenis_kendaraan' => $request->jenis_kendaraan,
                'warna' => $request->warna,
                'pemilik' => $request->pemilik,
                'id_user' => $idUser,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $idKendaraan = $kendaraan->id_kendaraan;
        }

        // Buat transaksi
        $transaksiId = DB::table('tb_transaksi')->insertGetId([
            'waktu_masuk' => now(),
            'status' => 'masuk',
            'id_kendaraan' => $idKendaraan,
            'id_tarif' => $request->id_tarif,
            'id_user' => $idUser,
            'id_area' => $request->id_area,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Log aktivitas
        DB::table('tb_log_aktivitas')->insert([
            'id_user' => $idUser,
            'aktivitas' => 'Input kendaraan: ' . $request->plat_nomor,
            'waktu_aktivitas' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('petugas.transaksi')->with('success', 'Kendaraan berhasil diinput. ID Transaksi: ' . $transaksiId);
    }
}

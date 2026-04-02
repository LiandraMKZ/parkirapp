<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TarifController extends Controller
{
    public function index()
    {
        $tarifs = DB::table('tb_tarif')->get();
        return view('dashboard.tarif.index', compact('tarifs'));
    }

    public function create()
    {
        return view('dashboard.tarif.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'tarif_per_jam' => 'required|numeric'
        ]);

        DB::table('tb_tarif')->insert([
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'tarif_per_jam' => $request->tarif_per_jam,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('tarif.index')->with('success', 'Tarif ditambahkan');
    }

    public function edit($id)
    {
        $tarif = DB::table('tb_tarif')->where('id_tarif', $id)->first();
        if (!$tarif) return redirect()->route('tarif.index')->with('error', 'Tarif tidak ditemukan');
        return view('dashboard.tarif.form', compact('tarif'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'tarif_per_jam' => 'required|numeric'
        ]);

        DB::table('tb_tarif')->where('id_tarif', $id)->update([
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'tarif_per_jam' => $request->tarif_per_jam,
            'updated_at' => now(),
        ]);

        return redirect()->route('tarif.index')->with('success', 'Tarif diperbarui');
    }

    public function destroy($id)
    {
        DB::table('tb_tarif')->where('id_tarif', $id)->delete();
        return redirect()->route('tarif.index')->with('success', 'Tarif dihapus');
    }
}

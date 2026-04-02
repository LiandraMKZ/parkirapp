<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class TransaksiController extends Controller
{
    public function index()
    {
        if (!Session::get('login') || Session::get('role') != 'petugas') {
            return redirect('/login')->with('error', 'Akses ditolak');
        }

        $idUser = Session::get('id_user');

        $transaksiAktif = DB::table('tb_transaksi')
            ->join('tb_kendaraan', 'tb_transaksi.id_kendaraan', '=', 'tb_kendaraan.id_kendaraan')
            ->join('tb_area_parkir', 'tb_transaksi.id_area', '=', 'tb_area_parkir.id_area')
            ->join('tb_tarif', 'tb_transaksi.id_tarif', '=', 'tb_tarif.id_tarif')
            ->where('tb_transaksi.id_user', $idUser)
            ->whereNull('tb_transaksi.waktu_keluar')
            ->select('tb_transaksi.*', 'tb_kendaraan.plat_nomor', 'tb_kendaraan.jenis_kendaraan', 'tb_area_parkir.nama_area', 'tb_tarif.tarif_per_jam')
            ->orderBy('tb_transaksi.waktu_masuk', 'desc')
            ->get()
            ->map(function($item) {
                $item->waktu_masuk = \Carbon\Carbon::parse($item->waktu_masuk);
                return $item;
            });

        return view('dashboard.petugas.transaksi', compact('transaksiAktif'));
    }

    public function checkout($id)
    {
        if (!Session::get('login') || Session::get('role') != 'petugas') {
            return redirect('/login')->with('error', 'Akses ditolak');
        }

        $idUser = Session::get('id_user');

        $transaksi = DB::table('tb_transaksi')
            ->join('tb_kendaraan', 'tb_transaksi.id_kendaraan', '=', 'tb_kendaraan.id_kendaraan')
            ->join('tb_tarif', 'tb_transaksi.id_tarif', '=', 'tb_tarif.id_tarif')
            ->join('tb_area_parkir', 'tb_transaksi.id_area', '=', 'tb_area_parkir.id_area')
            ->where('tb_transaksi.id_parkir', $id)
            ->where('tb_transaksi.id_user', $idUser)
            ->select('tb_transaksi.*', 'tb_kendaraan.plat_nomor', 'tb_kendaraan.jenis_kendaraan', 'tb_tarif.tarif_per_jam', 'tb_area_parkir.nama_area')
            ->first();

        if (!$transaksi) {
            return redirect()->route('petugas.transaksi')->with('error', 'Transaksi tidak ditemukan');
        }

        // Hitung durasi dan biaya (belum menyimpan) — tampilkan struk untuk konfirmasi
        $masuk = \Carbon\Carbon::parse($transaksi->waktu_masuk);
        $keluar = now();
        $durasi_menit = $masuk->diffInMinutes($keluar);
        $durasi_jam = ceil($durasi_menit / 60); // Pembulatan ke atas

        // Hitung biaya
        $biaya_total = $durasi_jam * $transaksi->tarif_per_jam;

        // Pastikan property waktu_masuk/waktu_keluar adalah Carbon sebelum view memanggil ->format()
        $transaksi->waktu_masuk = $masuk;
        $transaksi->waktu_keluar = $keluar;
        $transaksi->durasi_jam = $durasi_jam;
        $transaksi->biaya_total = $biaya_total;

        $needsConfirm = true;

        return view('dashboard.petugas.struk', compact('transaksi', 'needsConfirm'));
    }

    public function confirmCheckout(Request $request, $id)
    {
        if (!Session::get('login') || Session::get('role') != 'petugas') {
            return redirect('/login')->with('error', 'Akses ditolak');
        }

        $idUser = Session::get('id_user');

        $transaksi = DB::table('tb_transaksi')
            ->join('tb_kendaraan', 'tb_transaksi.id_kendaraan', '=', 'tb_kendaraan.id_kendaraan')
            ->where('id_parkir', $id)
            ->where('tb_transaksi.id_user', $idUser)
            ->select('tb_transaksi.*', 'tb_kendaraan.plat_nomor')
            ->first();

        if (!$transaksi) {
            return redirect()->route('petugas.transaksi')->with('error', 'Transaksi tidak ditemukan');
        }

        $masuk = \Carbon\Carbon::parse($transaksi->waktu_masuk);
        $keluar = now();
        $durasi_menit = $masuk->diffInMinutes($keluar);
        $durasi_jam = ceil($durasi_menit / 60);

        $tarif_per_jam = DB::table('tb_tarif')->where('id_tarif', $transaksi->id_tarif)->value('tarif_per_jam');
        $biaya_total = $durasi_jam * $tarif_per_jam;

        DB::table('tb_transaksi')->where('id_parkir', $id)->update([
            'waktu_keluar' => $keluar,
            'durasi_jam' => $durasi_jam,
            'biaya_total' => $biaya_total,
            'status' => 'keluar',
            'updated_at' => now(),
        ]);

        // Log aktivitas
        DB::table('tb_log_aktivitas')->insert([
            'id_user' => $idUser,
            'aktivitas' => 'Checkout kendaraan: ' . ($transaksi->plat_nomor ?? $transaksi->id_kendaraan),
            'waktu_aktivitas' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('petugas.transaksi')->with('success','Transaksi selesai');

    }

    public function struk($id)
    {
        if (!Session::get('login') || Session::get('role') != 'petugas') {
            return redirect('/login')->with('error', 'Akses ditolak');
        }

        $idUser = Session::get('id_user');

        $transaksi = DB::table('tb_transaksi')
            ->join('tb_kendaraan', 'tb_transaksi.id_kendaraan', '=', 'tb_kendaraan.id_kendaraan')
            ->join('tb_tarif', 'tb_transaksi.id_tarif', '=', 'tb_tarif.id_tarif')
            ->join('tb_area_parkir', 'tb_transaksi.id_area', '=', 'tb_area_parkir.id_area')
            ->where('tb_transaksi.id_parkir', $id)
            ->where('tb_transaksi.id_user', $idUser)
            ->select('tb_transaksi.*', 'tb_kendaraan.plat_nomor', 'tb_kendaraan.jenis_kendaraan', 'tb_kendaraan.warna', 'tb_tarif.tarif_per_jam', 'tb_area_parkir.nama_area')
            ->first();

        if (!$transaksi) {
            return redirect()->route('petugas.transaksi')->with('error', 'Transaksi tidak ditemukan');
        }

        $transaksi->waktu_masuk = \Carbon\Carbon::parse($transaksi->waktu_masuk);
        $transaksi->waktu_keluar = \Carbon\Carbon::parse($transaksi->waktu_keluar);

        return view('dashboard.petugas.struk', compact('transaksi'));
    }
}

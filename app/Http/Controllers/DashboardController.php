<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        // Cek apakah user sudah login
        if (!Session::get('login') || Session::get('role') != 'admin') {
            return redirect('/login')->with('error', 'Akses ditolak');
        }

        // Total users
        $totalUsers = DB::table('tb_user')->count();
        
        // Total petugas (hanya user dengan role petugas)
        $totalPetugas = DB::table('tb_user')->where('role', 'petugas')->count();
        
        // Total area parkir
        $totalArea = DB::table('tb_area_parkir')->count();
        
        // Total kendaraan di sistem
        $totalKendaraan = DB::table('tb_kendaraan')->count();
        
        // Total transaksi hari ini (dari semua petugas)
        $transaksiHariIni = DB::table('tb_transaksi')
            ->whereDate('waktu_keluar', today())
            ->where('status', 'selesai')
            ->count();
        
        // Pendapatan hari ini (dari semua petugas)
        $pendapatanHariIni = DB::table('tb_transaksi')
            ->whereDate('waktu_keluar', today())
            ->where('status', 'selesai')
            ->sum('biaya_total') ?? 0;
        
        // Total transaksi keseluruhan
        $totalTransaksi = DB::table('tb_transaksi')
            ->where('status', 'selesai')
            ->count();
        
        // Total pendapatan keseluruhan
        $totalPendapatan = DB::table('tb_transaksi')
            ->where('status', 'selesai')
            ->sum('biaya_total') ?? 0;
        
        // Transaksi minggu ini
        $transaksiMingguIni = DB::table('tb_transaksi')
            ->whereBetween('waktu_keluar', [now()->startOfWeek(), now()->endOfWeek()])
            ->where('status', 'selesai')
            ->count();
        
        // Pendapatan minggu ini
        $pendapatanMingguIni = DB::table('tb_transaksi')
            ->whereBetween('waktu_keluar', [now()->startOfWeek(), now()->endOfWeek()])
            ->where('status', 'selesai')
            ->sum('biaya_total') ?? 0;
        
        // Transaksi aktif (masih parkir)
        $transaksiAktif = DB::table('tb_transaksi')
            ->where('status', 'masuk')
            ->orWhereNull('waktu_keluar')
            ->count();
        
        // Data per area
        $areaData = DB::table('tb_area_parkir')->get();
        
        // Transaksi terbaru (dari semua petugas)
        $transaksiTerbaru = DB::table('tb_transaksi')
            ->join('tb_kendaraan', 'tb_transaksi.id_kendaraan', '=', 'tb_kendaraan.id_kendaraan')
            ->join('tb_user', 'tb_transaksi.id_user', '=', 'tb_user.id_user')
            ->join('tb_area_parkir', 'tb_transaksi.id_area', '=', 'tb_area_parkir.id_area')
            ->select('tb_transaksi.*', 'tb_kendaraan.plat_nomor', 'tb_kendaraan.jenis_kendaraan', 'tb_user.nama_lengkap', 'tb_area_parkir.nama_area')
            ->orderBy('tb_transaksi.waktu_keluar', 'desc')
            ->limit(15)
            ->get()
            ->map(function($item) {
                $item->waktu_masuk = \Carbon\Carbon::parse($item->waktu_masuk);
                $item->waktu_keluar = $item->waktu_keluar ? \Carbon\Carbon::parse($item->waktu_keluar) : null;
                return $item;
            });
        
        // Statistik per area (capacity & usage)
        $areaStats = DB::table('tb_area_parkir')
            ->leftJoin('tb_transaksi', function($join) {
                $join->on('tb_area_parkir.id_area', '=', 'tb_transaksi.id_area')
                    ->where('tb_transaksi.status', '=', 'masuk')
                    ->orWhereNull('tb_transaksi.waktu_keluar');
            })
            ->select('tb_area_parkir.id_area', 'tb_area_parkir.nama_area', 'tb_area_parkir.kapasitas', 
                     DB::raw('COUNT(DISTINCT CASE WHEN tb_transaksi.waktu_keluar IS NULL THEN tb_transaksi.id_parkir END) as parkir_aktif'))
            ->groupBy('tb_area_parkir.id_area', 'tb_area_parkir.nama_area', 'tb_area_parkir.kapasitas')
            ->get();

        return view('dashboard.admin', [
            'totalUsers' => $totalUsers,
            'totalPetugas' => $totalPetugas,
            'totalArea' => $totalArea,
            'totalKendaraan' => $totalKendaraan,
            'transaksiHariIni' => $transaksiHariIni,
            'pendapatanHariIni' => $pendapatanHariIni,
            'totalTransaksi' => $totalTransaksi,
            'totalPendapatan' => $totalPendapatan,
            'transaksiMingguIni' => $transaksiMingguIni,
            'pendapatanMingguIni' => $pendapatanMingguIni,
            'transaksiAktif' => $transaksiAktif,
            'areaData' => $areaData,
            'areaStats' => $areaStats,
            'transaksiTerbaru' => $transaksiTerbaru
        ]);
    }

    public function ownerDashboard()
    {
        if (!Session::get('login') || Session::get('role') != 'owner') {
            return redirect('/login')->with('error', 'Akses ditolak');
        }

        $idUser = Session::get('id_user');

        // Total kendaraan owner
        $totalKendaraan = DB::table('tb_kendaraan')
            ->where('id_user', $idUser)
            ->count();

        // Transaksi owner
        $totalTransaksi = DB::table('tb_transaksi')
            ->where('tb_transaksi.id_user', $idUser)
            ->count();

        // Total pendapatan owner
        $totalPendapatan = DB::table('tb_transaksi')
            ->where('tb_transaksi.id_user', $idUser)
            ->sum('biaya_total') ?? 0;

        // Pendapatan bulan ini
        $pendapatanBulanIni = DB::table('tb_transaksi')
            ->where('tb_transaksi.id_user', $idUser)
            ->whereMonth('created_at', now()->month)
            ->sum('biaya_total') ?? 0;

        // Kendaraan owner
        $kendaraanOwner = DB::table('tb_kendaraan')
            ->where('id_user', $idUser)
            ->get();

        // Transaksi terbaru owner
        $transaksiTerbaru = DB::table('tb_transaksi')
            ->join('tb_kendaraan', 'tb_transaksi.id_kendaraan', '=', 'tb_kendaraan.id_kendaraan')
            ->where('tb_transaksi.id_user', $idUser)
            ->select('tb_transaksi.*', 'tb_kendaraan.plat_nomor', 'tb_kendaraan.jenis_kendaraan')
            ->orderBy('tb_transaksi.created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                $item->waktu_masuk = \Carbon\Carbon::parse($item->waktu_masuk);
                $item->waktu_keluar = $item->waktu_keluar ? \Carbon\Carbon::parse($item->waktu_keluar) : null;
                return $item;
            });

        return view('dashboard.owner', [
            'totalKendaraan' => $totalKendaraan,
            'totalTransaksi' => $totalTransaksi,
            'totalPendapatan' => $totalPendapatan,
            'pendapatanBulanIni' => $pendapatanBulanIni,
            'kendaraanOwner' => $kendaraanOwner,
            'transaksiTerbaru' => $transaksiTerbaru
        ]);
    }

    public function petugasDashboard()
    {
        if (!Session::get('login') || Session::get('role') != 'petugas') {
            return redirect('/login')->with('error', 'Akses ditolak');
        }

        $idUser = Session::get('id_user');

        // Transaksi petugas hari ini
        $transaksiHariIni = DB::table('tb_transaksi')
            ->where('tb_transaksi.id_user', $idUser)
            ->whereDate('created_at', today())
            ->count();

        // Total transaksi petugas
        $totalTransaksi = DB::table('tb_transaksi')
            ->where('tb_transaksi.id_user', $idUser)
            ->count();

        // Kendaraan masuk hari ini
        $kendaraanMasuk = DB::table('tb_transaksi')
            ->where('tb_transaksi.id_user', $idUser)
            ->where('status', 'masuk')
            ->whereDate('created_at', today())
            ->count();

        // Kendaraan keluar hari ini
        $kendaraanKeluar = DB::table('tb_transaksi')
            ->where('tb_transaksi.id_user', $idUser)
            ->where('status', 'keluar')
            ->whereDate('created_at', today())
            ->count();

        // Transaksi aktif
        $transaksiAktif = DB::table('tb_transaksi')
            ->join('tb_kendaraan', 'tb_transaksi.id_kendaraan', '=', 'tb_kendaraan.id_kendaraan')
            ->join('tb_area_parkir', 'tb_transaksi.id_area', '=', 'tb_area_parkir.id_area')
            ->where('tb_transaksi.id_user', $idUser)
            ->whereNull('tb_transaksi.waktu_keluar')
            ->select('tb_transaksi.*', 'tb_kendaraan.plat_nomor', 'tb_kendaraan.jenis_kendaraan', 'tb_area_parkir.nama_area')
            ->orderBy('tb_transaksi.waktu_masuk', 'asc')
            ->limit(15)
            ->get()
            ->map(function($item) {
                $item->waktu_masuk = \Carbon\Carbon::parse($item->waktu_masuk);
                $item->waktu_keluar = $item->waktu_keluar ? \Carbon\Carbon::parse($item->waktu_keluar) : null;
                return $item;
            });

        return view('dashboard.petugas', [
            'transaksiHariIni' => $transaksiHariIni,
            'totalTransaksi' => $totalTransaksi,
            'kendaraanMasuk' => $kendaraanMasuk,
            'kendaraanKeluar' => $kendaraanKeluar,
            'transaksiAktif' => $transaksiAktif
        ]);
    }
}

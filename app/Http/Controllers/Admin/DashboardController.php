<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (session('role') !== 'admin') {
            return redirect('/login');
        }

        /* ================= USER DATA ================= */

        $totalUsers = DB::table('tb_user')->count();
        $totalPetugas = DB::table('tb_user')->where('role','petugas')->count();
        $totalArea = DB::table('tb_area_parkir')->count();
        $totalKendaraan = DB::table('tb_kendaraan')->count();


        /* ================= TRANSAKSI HARI INI ================= */

        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();

        $transaksiHariIni = DB::table('tb_transaksi')
            ->whereBetween('waktu_keluar', [$todayStart, $todayEnd])
            ->where('status','keluar')
            ->count();

        $pendapatanHariIni = DB::table('tb_transaksi')
            ->whereBetween('waktu_keluar', [$todayStart, $todayEnd])
            ->where('status','keluar')
            ->sum('biaya_total');


        /* ================= TRANSAKSI MINGGU INI ================= */

        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();

        $transaksiMingguIni = DB::table('tb_transaksi')
            ->whereBetween('waktu_keluar', [$weekStart, $weekEnd])
            ->where('status','keluar')
            ->count();

        $pendapatanMingguIni = DB::table('tb_transaksi')
            ->whereBetween('waktu_keluar', [$weekStart, $weekEnd])
            ->where('status','keluar')
            ->sum('biaya_total');


        /* ================= TOTAL ================= */

        $totalTransaksi = DB::table('tb_transaksi')
            ->where('status','keluar')
            ->count();

        $totalPendapatan = DB::table('tb_transaksi')
            ->where('status','keluar')
            ->sum('biaya_total');

        $transaksiAktif = DB::table('tb_transaksi')
            ->where('status','masuk')
            ->count();


        /* ================= AREA REALTIME ================= */

        $areaStats = DB::table('tb_area_parkir as a')
            ->leftJoin('tb_transaksi as t', function($join){
                $join->on('a.id_area','=','t.id_area')
                     ->where('t.status','=','masuk');
            })
            ->select(
                'a.nama_area',
                'a.kapasitas',
                DB::raw('COUNT(t.id_parkir) as parkir_aktif')
            )
            ->groupBy('a.id_area','a.nama_area','a.kapasitas')
            ->get();


        /* ================= TRANSAKSI TERBARU ================= */

        $transaksiTerbaru = DB::table('tb_transaksi as t')
            ->leftJoin('tb_kendaraan as k','t.id_kendaraan','=','k.id_kendaraan')
            ->leftJoin('tb_user as u','t.id_user','=','u.id_user')
            ->leftJoin('tb_area_parkir as a','t.id_area','=','a.id_area')
            ->select(
                't.*',
                'k.plat_nomor',
                'k.jenis_kendaraan',
                'u.nama_lengkap',
                'a.nama_area'
            )
            ->orderBy('t.id_parkir','desc')
            ->limit(10)
            ->get()
            ->map(function($row){
                $row->waktu_masuk = $row->waktu_masuk ? Carbon::parse($row->waktu_masuk) : null;
                $row->waktu_keluar = $row->waktu_keluar ? Carbon::parse($row->waktu_keluar) : null;
                return $row;
            });


        return view('dashboard.admin', compact(
            'totalUsers',
            'totalPetugas',
            'totalArea',
            'totalKendaraan',
            'transaksiHariIni',
            'pendapatanHariIni',
            'transaksiMingguIni',
            'pendapatanMingguIni',
            'totalTransaksi',
            'totalPendapatan',
            'transaksiAktif',
            'areaStats',
            'transaksiTerbaru'
        ));
    }
}

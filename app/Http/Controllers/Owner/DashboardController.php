<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Check owner role
        if (session('role') !== 'owner') {
            return redirect('/login');
        }

        // Get today's summary
        $todayTransactions = DB::table('tb_transaksi')
            ->whereDate('waktu_keluar', today())
            ->where('status', 'keluar')
            ->count();

        $todayIncome = DB::table('tb_transaksi')
            ->whereDate('waktu_keluar', today())
            ->where('status', 'keluar')
            ->sum('biaya_total');

        // Get this week's data
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();
        $weekTransactions = DB::table('tb_transaksi')
            ->whereBetween('waktu_keluar', [$weekStart, $weekEnd])
            ->where('status', 'keluar')
            ->count();

        $weekIncome = DB::table('tb_transaksi')
            ->whereBetween('waktu_keluar', [$weekStart, $weekEnd])
            ->where('status', 'keluar')
            ->sum('biaya_total');

        // Get this month's data
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $monthTransactions = DB::table('tb_transaksi')
            ->whereBetween('waktu_keluar', [$monthStart, $monthEnd])
            ->where('status', 'keluar')
            ->count();

        $monthIncome = DB::table('tb_transaksi')
            ->whereBetween('waktu_keluar', [$monthStart, $monthEnd])
            ->where('status', 'keluar')
            ->sum('biaya_total');

        // Get all time total
        $totalTransactions = DB::table('tb_transaksi')
            ->where('status', 'keluar')
            ->count();

        $totalIncome = DB::table('tb_transaksi')
            ->where('status', 'keluar')
            ->sum('biaya_total');

        return view('dashboard.owner', compact(
            'todayTransactions',
            'todayIncome',
            'weekTransactions',
            'weekIncome',
            'monthTransactions',
            'monthIncome',
            'totalTransactions',
            'totalIncome'
        ));
    }

    public function report()
    {
        if (session('role') !== 'owner') {
            return redirect('/login');
        }

        $period = request('period', 'daily');
        $month = request('month');
        $week = request('week');
        $year = request('year', now()->year);

        $query = DB::table('tb_transaksi')
            ->join('tb_kendaraan', 'tb_transaksi.id_kendaraan', '=', 'tb_kendaraan.id_kendaraan')
            ->join('tb_area_parkir', 'tb_transaksi.id_area', '=', 'tb_area_parkir.id_area')
            ->select(
                'tb_transaksi.id_parkir',
                'tb_kendaraan.plat_nomor',
                'tb_kendaraan.jenis_kendaraan',
                'tb_area_parkir.nama_area',
                'tb_transaksi.waktu_masuk',
                'tb_transaksi.waktu_keluar',
                'tb_transaksi.durasi_jam',
                'tb_transaksi.biaya_total',
                'tb_transaksi.status'
            )
            ->where('tb_transaksi.status', 'keluar');

        if ($period === 'daily') {
            $selectedDate = request('date', today());
            $start = Carbon::parse($selectedDate)->startOfDay();
            $end = Carbon::parse($selectedDate)->endOfDay();
            $query->whereBetween('tb_transaksi.waktu_keluar', [$start, $end]);
            $displayText = 'Harian: ' . Carbon::parse($selectedDate)->format('d/m/Y');
        } elseif ($period === 'weekly') {
            $weekStart = Carbon::now()->setISODate($year, $week)->startOfWeek()->startOfDay();
            $weekEnd = $weekStart->clone()->endOfWeek()->endOfDay();
            $query->whereBetween('tb_transaksi.waktu_keluar', [$weekStart, $weekEnd]);
            $displayText = 'Mingguan: Minggu ke-' . $week . ' ' . $year;
        } elseif ($period === 'monthly') {
            $start = Carbon::create($year, $month, 1)->startOfMonth();
            $end = Carbon::create($year, $month, 1)->endOfMonth();
            $query->whereBetween('tb_transaksi.waktu_keluar', [$start, $end]);
            $monthName = Carbon::createFromDate($year, $month, 1)->format('F Y');
            $displayText = 'Bulanan: ' . $monthName;
        }

        $transactions = $query->orderBy('tb_transaksi.waktu_keluar', 'desc')->get();
        $totalIncome = $transactions->sum('biaya_total');
        $totalCount = $transactions->count();

        return view('dashboard.owner.report', compact(
            'transactions',
            'totalIncome',
            'totalCount',
            'period',
            'displayText',
            'month',
            'week',
            'year'
        ));
    }
}

@extends('dashboard.layout')

@section('title', 'Dashboard Owner')

@section('content')
<div class="page-title">Dashboard Owner - Rekap Transaksi & Pendapatan</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-label">Transaksi Hari Ini</div>
        <div class="stat-value">{{ $todayTransactions }}</div>
        <div class="stat-unit">Kendaraan</div>
    </div>

    <div class="stat-card green">
        <div class="stat-label">Pendapatan Hari Ini</div>
        <div class="stat-value">Rp {{ number_format($todayIncome ?? 0, 0, ',', '.') }}</div>
        <div class="stat-unit">Total</div>
    </div>

    <div class="stat-card orange">
        <div class="stat-label">Transaksi Bulan Ini</div>
        <div class="stat-value">{{ $monthTransactions }}</div>
        <div class="stat-unit">Kendaraan</div>
    </div>

    <div class="stat-card red">
        <div class="stat-label">Pendapatan Bulan Ini</div>
        <div class="stat-value">Rp {{ number_format($monthIncome ?? 0, 0, ',', '.') }}</div>
        <div class="stat-unit">Total</div>
    </div>
</div>

<!-- Period Stats -->
<div class="card">
    <h3 class="card-title">📊 Ringkasan Pendapatan Berdasarkan Periode</h3>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 15px;">
        <!-- Daily -->
        <div style="padding: 18px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #667eea;">
            <div style="font-weight: 600; color: #333; margin-bottom: 8px;">📅 Harian (Hari Ini)</div>
            <div style="font-size: 20px; font-weight: 700; color: #667eea; margin-bottom: 4px;">{{ $todayTransactions }} Transaksi</div>
            <div style="font-size: 18px; font-weight: 600; color: #48bb78;">Rp {{ number_format($todayIncome ?? 0, 0, ',', '.') }}</div>
            <a href="{{ route('owner.report', ['period' => 'daily', 'date' => now()->format('Y-m-d')]) }}" class="btn btn-blue" style="display: inline-block; margin-top: 10px;">Lihat Detail</a>
        </div>

        <!-- Weekly -->
        <div style="padding: 18px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #48bb78;">
            <div style="font-weight: 600; color: #333; margin-bottom: 8px;">📆 Mingguan (Minggu Ini)</div>
            <div style="font-size: 20px; font-weight: 700; color: #48bb78; margin-bottom: 4px;">{{ $weekTransactions }} Transaksi</div>
            <div style="font-size: 18px; font-weight: 600; color: #667eea;">Rp {{ number_format($weekIncome ?? 0, 0, ',', '.') }}</div>
            <a href="{{ route('owner.report', ['period' => 'weekly', 'week' => now()->week, 'year' => now()->year]) }}" class="btn btn-blue" style="display: inline-block; margin-top: 10px;">Lihat Detail</a>
        </div>

        <!-- Monthly -->
        <div style="padding: 18px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #ed8936;">
            <div style="font-weight: 600; color: #333; margin-bottom: 8px;">📈 Bulanan (Bulan Ini)</div>
            <div style="font-size: 20px; font-weight: 700; color: #ed8936; margin-bottom: 4px;">{{ $monthTransactions }} Transaksi</div>
            <div style="font-size: 18px; font-weight: 600; color: #667eea;">Rp {{ number_format($monthIncome ?? 0, 0, ',', '.') }}</div>
            <a href="{{ route('owner.report', ['period' => 'monthly', 'month' => now()->month, 'year' => now()->year]) }}" class="btn btn-blue" style="display: inline-block; margin-top: 10px;">Lihat Detail</a>
        </div>
    </div>
</div>

<!-- Total Summary -->
<div class="card">
    <h3 class="card-title">💰 Total Pendapatan Keseluruhan</h3>

    <div style="padding: 25px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; color: white; text-align: center;">
        <div style="font-size: 14px; opacity: 0.9; margin-bottom: 12px; text-transform: uppercase; letter-spacing: 1px;">Total Transaksi Selesai</div>
        <div style="font-size: 36px; font-weight: 700; margin-bottom: 20px;">{{ $totalTransactions }} Transaksi</div>
        <div style="font-size: 14px; opacity: 0.9; margin-bottom: 8px;">Total Pendapatan</div>
        <div style="font-size: 48px; font-weight: 700;">Rp {{ number_format($totalIncome ?? 0, 0, ',', '.') }}</div>
    </div>
</div>

<!-- Quick Access -->
<div class="card">
    <h3 class="card-title">⚡ Akses Cepat Laporan</h3>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
        <a href="{{ route('owner.report', ['period' => 'daily', 'date' => now()->format('Y-m-d')]) }}" class="btn btn-blue" style="display: block; text-align: center; padding: 15px;">📋 Laporan Harian</a>
        <a href="{{ route('owner.report', ['period' => 'weekly', 'week' => now()->week, 'year' => now()->year]) }}" class="btn btn-blue" style="display: block; text-align: center; padding: 15px;">📅 Laporan Mingguan</a>
        <a href="{{ route('owner.report', ['period' => 'monthly', 'month' => now()->month, 'year' => now()->year]) }}" class="btn btn-blue" style="display: block; text-align: center; padding: 15px;">📊 Laporan Bulanan</a>
    </div>
</div>

@endsection

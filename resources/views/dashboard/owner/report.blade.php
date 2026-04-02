@extends('dashboard.layout')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="page-title">📊 Laporan Transaksi - {{ $displayText }}</div>

<!-- Filter Section -->
<div class="card">
    <h3 class="card-title">🔍 Filter Laporan</h3>

    <form method="GET" action="{{ route('owner.report') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
        <div>
            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Tipe Laporan</label>
            <select name="period" onchange="this.form.submit()" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                <option value="daily" {{ $period === 'daily' ? 'selected' : '' }}>Harian</option>
                <option value="weekly" {{ $period === 'weekly' ? 'selected' : '' }}>Mingguan</option>
                <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>Bulanan</option>
            </select>
        </div>

        @if($period === 'daily')
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Tanggal</label>
                <input type="date" name="date" value="{{ request('date', now()->format('Y-m-d')) }}" onchange="this.form.submit()" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
            </div>
        @elseif($period === 'weekly')
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Minggu</label>
                <input type="number" name="week" min="1" max="52" value="{{ $week }}" onchange="this.form.submit()" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Tahun</label>
                <input type="number" name="year" value="{{ $year }}" onchange="this.form.submit()" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
            </div>
        @elseif($period === 'monthly')
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Bulan</label>
                <select name="month" onchange="this.form.submit()" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::createFromDate($year, $m, 1)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Tahun</label>
                <input type="number" name="year" value="{{ $year }}" onchange="this.form.submit()" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
            </div>
        @endif
    </form>
</div>

<!-- Summary Cards -->
<div class="stats-grid">
    <div class="stat-card green">
        <div class="stat-label">Total Transaksi</div>
        <div class="stat-value">{{ $totalCount }}</div>
        <div class="stat-unit">Kendaraan</div>
    </div>

    <div class="stat-card blue">
        <div class="stat-label">Total Pendapatan</div>
        <div class="stat-value">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
        <div class="stat-unit">Periode ini</div>
    </div>

    <div class="stat-card orange">
        <div class="stat-label">Rata-rata Per Transaksi</div>
        <div class="stat-value">Rp {{ number_format($totalCount > 0 ? $totalIncome / $totalCount : 0, 0, ',', '.') }}</div>
        <div class="stat-unit">Per kendaraan</div>
    </div>
</div>

<!-- Transactions Table -->
<div class="card">
    <h3 class="card-title">📋 Detail Transaksi</h3>

    @if($transactions->count() > 0)
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Plat Nomor</th>
                        <th>Jenis Kendaraan</th>
                        <th>Area Parkir</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $key => $t)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td><strong>{{ $t->plat_nomor }}</strong></td>
                            <td>{{ ucfirst($t->jenis_kendaraan) }}</td>
                            <td>{{ $t->nama_area }}</td>
                            <td>{{ \Carbon\Carbon::parse($t->waktu_masuk)->format('d/m/Y H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($t->waktu_keluar)->format('d/m/Y H:i') }}</td>
                            <td>{{ $t->durasi_jam }} jam</td>
                            <td style="font-weight: 600; color: #48bb78;">Rp {{ number_format($t->biaya_total, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                </tbody>
            </table>
        </div>

        <!-- Export Button -->
        <div style="margin-top: 20px; display: flex; gap: 10px;">
            <button onclick="window.print()" class="btn btn-blue" style="padding: 10px 20px;">🖨️ Cetak Laporan</button>
        </div>
    @else
        <div style="text-align: center; padding: 40px; color: #999;">
            <p style="font-size: 16px;">Tidak ada transaksi untuk periode yang dipilih</p>
        </div>
    @endif
</div>

<!-- Back Button -->
<div style="margin-top: 20px;">
    <a href="{{ route('owner.dashboard') }}" class="btn btn-blue" style="padding: 10px 20px;">← Kembali ke Dashboard</a>
</div>

<style>
    @media print {
        .navbar, form, a, button { display: none !important; }
        .container { max-width: 100%; }
    }
</style>

@endsection

@extends('dashboard.layout')

@section('title', 'Dashboard Admin')

@section('content')
<div class="page-title">Dashboard Admin - Monitoring Sistem Parkir</div>

<!-- Top Stats Grid -->
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-label">Total Users</div>
        <div class="stat-value">{{ $totalUsers }}</div>
        <div class="stat-unit">pengguna terdaftar</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Total Petugas</div>
        <div class="stat-value">{{ $totalPetugas }}</div>
        <div class="stat-unit">petugas aktif</div>
    </div>
    <div class="stat-card orange">
        <div class="stat-label">Total Area Parkir</div>
        <div class="stat-value">{{ $totalArea }}</div>
        <div class="stat-unit">area tersedia</div>
    </div>
    <div class="stat-card red">
        <div class="stat-label">Total Kendaraan</div>
        <div class="stat-value">{{ $totalKendaraan }}</div>
        <div class="stat-unit">kendaraan terdaftar</div>
    </div>
</div>

<!-- Performance Cards -->
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-label">Transaksi Hari Ini</div>
        <div class="stat-value">{{ $transaksiHariIni }}</div>
        <div class="stat-unit">dari semua petugas</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Pendapatan Hari Ini</div>
        <div class="stat-value">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div>
        <div class="stat-unit">hari ini</div>
    </div>
    <div class="stat-card orange">
        <div class="stat-label">Transaksi Minggu Ini</div>
        <div class="stat-value">{{ $transaksiMingguIni }}</div>
        <div class="stat-unit">minggu ini</div>
    </div>
    <div class="stat-card red">
        <div class="stat-label">Pendapatan Minggu Ini</div>
        <div class="stat-value">Rp {{ number_format($pendapatanMingguIni, 0, ',', '.') }}</div>
        <div class="stat-unit">minggu ini</div>
    </div>
</div>

<!-- Management Card -->
<div class="card">
    <h3 class="card-title">⚙️ Management & Konfigurasi</h3>
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap:12px;">
        <a href="/admin/users" class="btn btn-blue" style="padding:12px 14px; text-align:center;">👥 Manajemen User</a>
        <a href="/admin/tarif" class="btn btn-blue" style="padding:12px 14px; text-align:center;">💵 Manajemen Tarif</a>
        <a href="/admin/kendaraan" class="btn btn-blue" style="padding:12px 14px; text-align:center;">🚗 Manajemen Kendaraan</a>
        <a href="/admin/logs" class="btn btn-blue" style="padding:12px 14px; text-align:center;">📋 Log Aktivitas</a>
    </div>
</div>

<!-- Total Summary -->
<div class="card">
    <h3 class="card-title">💰 Ringkasan Pendapatan Keseluruhan</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
        <div style="padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; color: white; text-align: center;">
            <div style="font-size: 13px; opacity: 0.9; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">Total Transaksi Selesai</div>
            <div style="font-size: 36px; font-weight: 700;">{{ $totalTransaksi }}</div>
            <div style="font-size: 12px; opacity: 0.9; margin-top: 10px;">Sepanjang waktu</div>
        </div>
        <div style="padding: 20px; background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); border-radius: 10px; color: white; text-align: center;">
            <div style="font-size: 13px; opacity: 0.9; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">Total Pendapatan</div>
            <div style="font-size: 36px; font-weight: 700;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            <div style="font-size: 12px; opacity: 0.9; margin-top: 10px;">Sepanjang waktu</div>
        </div>
        <div style="padding: 20px; background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%); border-radius: 10px; color: white; text-align: center;">
            <div style="font-size: 13px; opacity: 0.9; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;">Transaksi Aktif</div>
            <div style="font-size: 36px; font-weight: 700;">{{ $transaksiAktif }}</div>
            <div style="font-size: 12px; opacity: 0.9; margin-top: 10px;">Masih parkir</div>
        </div>
    </div>
</div>

<!-- Area Status -->
<div class="card">
    <h3 class="card-title">📍 Status Area Parkir (Real-time)</h3>
    <div class="area-list">
        @forelse($areaStats as $area)
            @php
                $percentage = $area->kapasitas > 0 ? ($area->parkir_aktif / $area->kapasitas) * 100 : 0;
            @endphp
            <div class="area-item">
                <div>
                    <div class="area-name">{{ $area->nama_area }}</div>
                    <div class="area-info">Parkir aktif: {{ $area->parkir_aktif }} / {{ $area->kapasitas }} slot</div>
                </div>
                <div class="area-capacity">
                    <div class="capacity-bar">
                        <div class="capacity-fill" style="width: {{ min($percentage, 100) }}%"></div>
                    </div>
                    <div class="capacity-text">{{ round($percentage, 1) }}%</div>
                </div>
            </div>
        @empty
            <p style="text-align: center; color: #999; padding: 20px;">Tidak ada data area parkir</p>
        @endforelse
    </div>
</div>

<!-- Recent Transactions -->
<div class="card">
    <h3 class="card-title">🔄 Transaksi Terbaru (Dari Semua Petugas)</h3>
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Plat Nomor</th>
                    <th>Jenis</th>
                    <th>Petugas</th>
                    <th>Area</th>
                    <th>Waktu Masuk</th>
                    <th>Waktu Keluar</th>
                    <th>Durasi</th>
                    <th>Biaya</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $key => $t)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td><strong>{{ $t->plat_nomor }}</strong></td>
                        <td>{{ ucfirst($t->jenis_kendaraan) }}</td>
                        <td>{{ $t->nama_lengkap }}</td>
                        <td>{{ $t->nama_area }}</td>
                        <td>{{ $t->waktu_masuk->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($t->waktu_keluar)
                                {{ $t->waktu_keluar->format('d/m/Y H:i') }}
                            @else
                                <span class="badge badge-info">MASIH PARKIR</span>
                            @endif
                        </td>
                        <td>{{ $t->durasi_jam ?? '-' }} jam</td>
                        <td style="font-weight: 600; color: #48bb78;">Rp {{ number_format($t->biaya_total ?? 0, 0, ',', '.') }}</td>
                        <td>
                            @if($t->status === 'selesai')
                                <span class="badge badge-success">SELESAI</span>
                            @else
                                <span class="badge badge-info">{{ strtoupper($t->status) }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align: center; color: #999; padding: 20px;">Belum ada transaksi</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@extends('dashboard.layout')

@section('title', 'Dashboard Petugas')

@section('content')
    <div class="card">
        <h2>Dashboard Petugas Parkir</h2>
        <div class="top-actions">
            <a href="/petugas/input-kendaraan" class="btn btn-blue">+ Input Kendaraan Masuk</a>
            <a href="/petugas/transaksi" class="btn btn-green">Kelola Transaksi</a>
        </div>
    </div>

    <!-- Statistics -->
    <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:16px">
        <div class="card" style="border-left:4px solid #667eea">
            <div style="font-size:12px; color:#666; text-transform:uppercase; font-weight:600">Transaksi Hari Ini</div>
            <div style="font-size:32px; font-weight:700; margin-top:8px">{{ $transaksiHariIni }}</div>
        </div>
        <div class="card" style="border-left:4px solid #48bb78">
            <div style="font-size:12px; color:#666; text-transform:uppercase; font-weight:600">Total Transaksi</div>
            <div style="font-size:32px; font-weight:700; margin-top:8px">{{ $totalTransaksi }}</div>
        </div>
        <div class="card" style="border-left:4px solid #ed8936">
            <div style="font-size:12px; color:#666; text-transform:uppercase; font-weight:600">Kendaraan Masuk Hari Ini</div>
            <div style="font-size:32px; font-weight:700; margin-top:8px">{{ $kendaraanMasuk }}</div>
        </div>
        <div class="card" style="border-left:4px solid #f56565">
            <div style="font-size:12px; color:#666; text-transform:uppercase; font-weight:600">Kendaraan Keluar Hari Ini</div>
            <div style="font-size:32px; font-weight:700; margin-top:8px">{{ $kendaraanKeluar }}</div>
        </div>
    </div>

    <!-- Active Transactions -->
    <div class="card">
        <h3 style="margin-bottom:12px">Transaksi Aktif (Kendaraan Masuk)</h3>
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Plat Nomor</th>
                        <th>Jenis</th>
                        <th>Area</th>
                        <th>Waktu Masuk</th>
                        <th>Durasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiAktif as $t)
                        @php
                            $masuk = $t->waktu_masuk;
                            $sekarang = \Carbon\Carbon::now();
                            $durasi = $masuk->diffInMinutes($sekarang);
                            $jam = floor($durasi / 60);
                            $menit = $durasi % 60;
                        @endphp
                        <tr>
                            <td><strong>{{ $t->plat_nomor }}</strong></td>
                            <td>{{ $t->jenis_kendaraan }}</td>
                            <td>{{ $t->nama_area }}</td>
                            <td>{{ $t->waktu_masuk->format('H:i') }}</td>
                            <td>{{ $jam }}h {{ $menit }}m</td>
                            <td>
                                <a href="{{ route('petugas.checkout', $t->id_parkir) }}" style="padding:6px 12px; background:#48bb78; color:#fff; border:none; border-radius:6px; cursor:pointer; text-decoration:none; display:inline-block">Checkout</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:#999">Tidak ada transaksi aktif</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

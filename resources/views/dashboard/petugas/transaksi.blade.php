@extends('dashboard.layout')

@section('title', 'Manajemen Transaksi')

@section('content')
    <div class="card">
        <h2>Manajemen Transaksi Parkir</h2>
        <div class="top-actions">
            <a href="/petugas/input-kendaraan" class="btn btn-blue">+ Input Kendaraan Baru</a>
            <a href="/petugas/dashboard" class="btn btn-blue">Kembali ke Dashboard</a>
        </div>

        @if(session('success'))<div class="message-success">{{ session('success') }}</div>@endif

        @if(count($transaksiAktif) > 0)
            <table style="margin-top:12px">
                <thead>
                    <tr>
                        <th>Plat Nomor</th>
                        <th>Jenis</th>
                        <th>Area</th>
                        <th>Waktu Masuk</th>
                        <th>Durasi</th>
                        <th>Tarif/Jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksiAktif as $t)
                        @php
                            $masuk = $t->waktu_masuk;
                            $sekarang = \Carbon\Carbon::now();
                            $durasi = $masuk->diffInMinutes($sekarang);
                            $jam = floor($durasi / 60);
                            $menit = $durasi % 60;
                            $estimasiBiaya = $jam * $t->tarif_per_jam;
                        @endphp
                        <tr>
                            <td><strong>{{ $t->plat_nomor }}</strong></td>
                            <td>{{ $t->jenis_kendaraan }}</td>
                            <td>{{ $t->nama_area }}</td>
                            <td>{{ $t->waktu_masuk->format('H:i') }}</td>
                            <td>{{ $jam }}h {{ $menit }}m</td>
                            <td>Rp {{ number_format($t->tarif_per_jam,0,',','.') }}</td>
                            <td>
                                <a href="{{ route('petugas.checkout', $t->id_parkir) }}"class="btn btn-success" style="padding:3px 8px; background:#48bb78; color:#fff; border-radius:5px; text-decoration:none; font-weight:500">Checkout</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="text-align:center; padding:24px; color:#999">
                <p style="font-size:18px">Tidak ada transaksi aktif</p>
                <a href="/petugas/input-kendaraan" class="btn btn-blue" style="display:inline-block; margin-top:12px">Mulai Input Kendaraan</a>
            </div>
        @endif
    </div>
@endsection

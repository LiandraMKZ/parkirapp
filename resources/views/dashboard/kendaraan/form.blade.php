@extends('dashboard.layout')

@section('title', isset($kendaraan) ? 'Edit Kendaraan' : 'Tambah Kendaraan')

@section('content')
    <div class="card">
        <h2>{{ isset($kendaraan) ? 'Edit Kendaraan' : 'Tambah Kendaraan' }}</h2>
        <div class="top-actions">
            <a href="/admin/dashboard" class="btn btn-blue">Kembali ke Dashboard</a>
            <a href="/admin/kendaraan" class="btn btn-blue">Daftar Kendaraan</a>
        </div>
        <form method="POST" action="{{ isset($kendaraan) ? url('/admin/kendaraan/'.$kendaraan->id_kendaraan) : url('/admin/kendaraan') }}">
            @csrf
            @if(isset($kendaraan)) @method('PUT') @endif

            <div class="form-row">
                <label>Plat Nomor</label>
                <input type="text" name="plat_nomor" value="{{ old('plat_nomor', $kendaraan->plat_nomor ?? '') }}">
            </div>

            <div class="form-row">
                <label>Jenis Kendaraan</label>
                <input type="text" name="jenis_kendaraan" value="{{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan ?? '') }}">
            </div>

            <div class="form-row">
                <label>Warna</label>
                <input type="text" name="warna" value="{{ old('warna', $kendaraan->warna ?? '') }}">
            </div>

            <div class="form-row">
                <label>Pemilik</label>
                <input type="text" name="pemilik" value="{{ old('pemilik', $kendaraan->pemilik ?? '') }}">
            </div>

            <div class="form-row">
                <label>Petugas (pemilik akun)</label>
                <select name="id_user">
                    @foreach($users as $u)
                        <option value="{{ $u->id_user }}" {{ (old('id_user', $kendaraan->id_user ?? '') == $u->id_user)?'selected':'' }}>{{ $u->nama_lengkap }} ({{ $u->username }})</option>
                    @endforeach
                </select>
            </div>

            <div style="margin-top:12px">
                <button type="submit" class="btn btn-green">Simpan</button>
                <a href="/admin/kendaraan"class="btn btn-red">Batal</a>
            </div>
        </form>

        @if ($errors->any())
            <div class="message-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection

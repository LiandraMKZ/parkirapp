@extends('dashboard.layout')

@section('title', isset($tarif) ? 'Edit Tarif' : 'Tambah Tarif')

@section('content')
    <div class="card">
        <h2>{{ isset($tarif) ? 'Edit Tarif' : 'Tambah Tarif' }}</h2>
        <div class="top-actions">
            <a href="/admin/dashboard" class="btn">Kembali ke Dashboard</a>
            <a href="/admin/tarif" class="btn">Daftar Tarif</a>
        </div>
        <form method="POST" action="{{ isset($tarif) ? url('/admin/tarif/'.$tarif->id_tarif) : url('/admin/tarif') }}">
            @csrf
            @if(isset($tarif)) @method('PUT') @endif

            <div class="form-row">
                <label>Jenis Kendaraan</label>
                <select name="jenis_kendaraan">
                    <option value="motor" {{ (old('jenis_kendaraan', $tarif->jenis_kendaraan ?? '')=='motor')?'selected':'' }}>motor</option>
                    <option value="mobil" {{ (old('jenis_kendaraan', $tarif->jenis_kendaraan ?? '')=='mobil')?'selected':'' }}>mobil</option>
                    <option value="lainnya" {{ (old('jenis_kendaraan', $tarif->jenis_kendaraan ?? '')=='lainnya')?'selected':'' }}>lainnya</option>
                </select>
            </div>

            <div class="form-row">
                <label>Tarif Per Jam</label>
                <input type="text" name="tarif_per_jam" value="{{ old('tarif_per_jam', $tarif->tarif_per_jam ?? '') }}">
            </div>

            <div style="margin-top:12px">
                <button type="submit" class="btn btn-green">Simpan</button>
                <a href="/admin/tarif" class="btn btn-red">Batal</a>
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

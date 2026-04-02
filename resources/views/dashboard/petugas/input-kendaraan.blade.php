@extends('dashboard.layout')

@section('title', 'Input Kendaraan')

@section('content')
    <div class="card">
        <h2>Input Kendaraan Masuk</h2>
        <div class="top-actions">
            <a href="/petugas/dashboard" class="btn btn-blue">Kembali ke Dashboard</a>
            <a href="/petugas/transaksi" class="btn btn-blue">Daftar Transaksi</a>
        </div>

        @if(session('success'))<div class="message-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="message-error">{{ session('error') }}</div>@endif

        <form method="POST" action="{{ route('petugas.store') }}" style="max-width:600px">
            @csrf

            <div class="form-row">
                <label>Plat Nomor <span style="color:red">*</span></label>
                <input type="text" name="plat_nomor" value="{{ old('plat_nomor') }}" required>
                @error('plat_nomor') <span style="color:red; font-size:12px">{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <label>Jenis Kendaraan <span style="color:red">*</span></label>
                <input type="text" name="jenis_kendaraan" value="{{ old('jenis_kendaraan') }}" placeholder="e.g. Motor, Mobil" required>
                @error('jenis_kendaraan') <span style="color:red; font-size:12px">{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <label>Warna</label>
                <input type="text" name="warna" value="{{ old('warna') }}">
            </div>

            <div class="form-row">
                <label>Pemilik</label>
                <input type="text" name="pemilik" value="{{ old('pemilik') }}">
            </div>

            <div class="form-row">
                <label>Area Parkir <span style="color:red">*</span></label>
                <select name="id_area" required>
                    <option value="">-- Pilih Area --</option>
                    @foreach($areas as $area)
                        <option value="{{ $area->id_area }}" {{ old('id_area')==$area->id_area ? 'selected' : '' }}>
                            {{ $area->nama_area }}
                        </option>
                    @endforeach
                </select>
                @error('id_area') <span style="color:red; font-size:12px">{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <label>Tarif Kendaraan <span style="color:red">*</span></label>
                <select name="id_tarif" required>
                    <option value="">-- Pilih Tarif --</option>
                    @foreach($tarifs as $tarif)
                        <option value="{{ $tarif->id_tarif }}" {{ old('id_tarif')==$tarif->id_tarif ? 'selected' : '' }}>
                            {{ ucfirst($tarif->jenis_kendaraan) }} - Rp {{ number_format($tarif->tarif_per_jam,0,',','.') }}/jam
                        </option>
                    @endforeach
                </select>
                @error('id_tarif') <span style="color:red; font-size:12px">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top:12px">
                <button type="submit" class="btn btn-green">Input Kendaraan</button>    
            </div>
        </form>

        @if ($errors->any())
            <div class="message-error" style="margin-top:12px">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection

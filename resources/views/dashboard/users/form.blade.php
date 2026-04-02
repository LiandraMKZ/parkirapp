@extends('dashboard.layout')

@section('title', isset($user) ? 'Edit User' : 'Tambah User')

@section('content')
    <div class="card">
        <h2>{{ isset($user) ? 'Edit User' : 'Tambah User' }}</h2>
        <div class="top-actions">
            <a href="/admin/dashboard" class="btn btn-blue">Kembali ke Dashboard</a>
            <a href="/admin/users" class="btn">Daftar User</a>
        </div>
        <form method="POST" action="{{ isset($user) ? url('/admin/users/'.$user->id_user) : url('/admin/users') }}">
            @csrf
            @if(isset($user)) @method('PUT') @endif

            <div class="form-row">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap ?? '') }}">
            </div>

            <div class="form-row">
                <label>Username</label>
                <input type="text" name="username" value="{{ old('username', $user->username ?? '') }}">
            </div>

            <div class="form-row">
                <label>Password {{ isset($user) ? '(kosongkan jika tidak ingin mengganti)' : '' }}</label>
                <input type="password" name="password">
            </div>

            <div class="form-row">
                <label>Ulang Password</label>
                <input type="password" name="password_confirmation">
            </div>

            <div class="form-row">
                <label>Role</label>
                <select name="role">
                    <option value="admin" {{ (old('role', $user->role ?? '')=='admin')?'selected':'' }}>admin</option>
                    <option value="petugas" {{ (old('role', $user->role ?? '')=='petugas')?'selected':'' }}>petugas</option>
                    <option value="owner" {{ (old('role', $user->role ?? '')=='owner')?'selected':'' }}>owner</option>
                </select>
            </div>

            <div class="form-row">
                <label><input type="checkbox" name="status_aktif"
{{ (old('status_aktif', $user->status_aktif ?? 1) ? 'checked' : '') }}
{{ session('id_user') == ($user->id_user ?? null) ? 'disabled' : '' }}> Aktif</label>
                </div>

            <div style="margin-top:12px">
                <button type="submit" class="btn btn-green">Simpan</button>
                <a href="/admin/users"class="btn btn-red">Batal</a>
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

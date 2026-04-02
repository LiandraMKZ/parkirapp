@extends('dashboard.layout')

@section('title', 'Manajemen User')

@section('content')
    <div class="card">
        <h2>Manajemen User</h2>
        <div class="top-actions">
            <a href="/admin/users/create" class="btn btn-blue">+ Tambah User</a>
            <a href="/admin/dashboard" class="btn btn-blue">Kembali ke Dashboard</a>
        </div>

        @if(session('success'))<div class="message-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="message-error">{{ session('error') }}</div>@endif

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>{{ $u->id_user }}</td>
                    <td>{{ $u->nama_lengkap }}</td>
                    <td>{{ $u->username }}</td>
                    <td>{{ $u->role }}</td>
                    <td>{{ $u->status_aktif ? 'Aktif' : 'Nonaktif' }}</td>
                    <td>
                        <a href="/admin/users/{{ $u->id_user }}/edit"class="btn btn-blue">Edit</a>
                        <form action="/admin/users/{{ $u->id_user }}" method="POST" style="display:inline" class="delete-form">
                            @csrf
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@extends('dashboard.layout')

@section('title', 'Log Aktivitas')

@section('content')
    <div class="card">
        <h2>Log Aktivitas</h2>
        <div class="top-actions">
            <a href="/admin/dashboard" class="btn btn-blue">Kembali ke Dashboard</a>
        </div>
        <table>
            <thead>
                <tr><th>ID</th><th>User</th><th>Aktivitas</th><th>Waktu</th></tr>
            </thead>
            <tbody>
                @foreach($logs as $l)
                <tr>
                    <td>{{ $l->id_log }}</td>
                    <td>{{ $l->nama_lengkap }}</td>
                    <td>{{ $l->aktivitas }}</td>
                    <td>{{ $l->waktu_aktivitas }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

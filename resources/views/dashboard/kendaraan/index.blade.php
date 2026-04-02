@extends('dashboard.layout')

@section('title', 'Manajemen Kendaraan')

@section('content')
    <div class="card">
        <h2>Manajemen Kendaraan</h2>
        <div class="top-actions">
            <a href="/admin/kendaraan/create" class="btn btn-blue">+ Tambah Kendaraan</a>
            <a href="/admin/dashboard" class="btn btn-blue">Kembali ke Dashboard</a>
        </div>

        @if(session('success'))<div class="message-success">{{ session('success') }}</div>@endif

        <table>
            <thead>
                <tr><th>ID</th><th>Plat</th><th>Jenis</th><th>Pemilik</th><th>Petugas</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($kendaraans as $k)
                <tr>
                    <td>{{ $k->id_kendaraan }}</td>
                    <td>{{ $k->plat_nomor }}</td>
                    <td>{{ $k->jenis_kendaraan }}</td>
                    <td>{{ $k->pemilik }}</td>
                    <td>{{ $k->nama_lengkap }}</td>
                    <td>
                        <a href="/admin/kendaraan/{{ $k->id_kendaraan }}/edit" class="btn btn-blue">Edit</a>
                        <form action="/admin/kendaraan/{{ $k->id_kendaraan }}" method="POST" style="display:inline" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" 
                                onclick="confirmDelete(this, '{{ $k->jenis_kendaraan }}')" 
                                class="btn btn-red">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            </tbody>
        </table>
    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(button, userName) {

    const form = button.closest('form');

    Swal.fire({
        title: 'Hapus Kendaraan?',
        html: `Apakah Anda yakin ingin menghapus kendaraan <strong>${userName}</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}
</script>
@endsection

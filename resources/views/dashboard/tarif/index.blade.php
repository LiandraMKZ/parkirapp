@extends('dashboard.layout')

@section('title', 'Manajemen Tarif')

@section('content')
    <div class="card">
        <h2>Manajemen Tarif</h2>
        <div class="top-actions">
            <a href="/admin/tarif/create" class="btn btn-blue">+ Tambah Tarif</a>
            <a href="/admin/dashboard" class="btn btn-blue">Kembali ke Dashboard</a>
        </div>

        @if(session('success'))<div class="message-success">{{ session('success') }}</div>@endif

        <table>
            <thead>
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
                <tr><th>ID</th><th>Jenis Kendaraan</th><th>Tarif Per Jam</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($tarifs as $t)
                <tr>
                    <td>{{ $t->id_tarif }}</td>
                    <td>{{ ucfirst($t->jenis_kendaraan) }}</td>
                    <td>Rp {{ number_format($t->tarif_per_jam,0,',','.') }}</td>
                    <td>
                        <a href="/admin/tarif/{{ $t->id_tarif }}/edit" class="btn btn-blue">Edit</a>
                        <form action="/admin/tarif/{{ $t->id_tarif }}" method="POST" style="display:inline" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" 
                                onclick="confirmDelete(this, '{{ $t->jenis_kendaraan }}')" 
                                class="btn btn-red">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(button, userName) {

    const form = button.closest('form');

    Swal.fire({
        title: 'Hapus Tarif?',
        html: `Apakah Anda yakin ingin menghapus tarif <strong>${userName}</strong>?`,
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

@extends('dashboard.layout')

@section('title', 'Struk Parkir')

@section('content')
    <div class="receipt-wrapper">
        <div class="card">
            <div class="text-center mb-3">
                <h2 class="mb-0">🅿️ STRUK PARKIR</h2>
                <p class="muted mb-0">Parkir App - Sistem Manajemen Parkir</p>
            </div>

            <div class="dashed-section">
                <div class="d-flex justify-content-between mb-2">
                    <span class="muted">Plat Nomor:</span>
                    <strong class="h5">{{ $transaksi->plat_nomor }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="muted">Jenis Kendaraan:</span>
                    <span>{{ ucfirst($transaksi->jenis_kendaraan) }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="muted">Warna:</span>
                    <span>{{ $transaksi->warna ?? '-' }}</span>
                </div>
            </div>

            <div class="dashed-section">
                <div class="d-flex justify-content-between mb-2">
                    <span class="muted">Area Parkir:</span>
                    <strong>{{ $transaksi->nama_area }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="muted">Waktu Masuk:</span>
                    <span>{{ $transaksi->waktu_masuk->format('d/m/Y H:i') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="muted">Waktu Keluar:</span>
                    <span>{{ $transaksi->waktu_keluar->format('d/m/Y H:i') }}</span>
                </div>
            </div>

            <div class="dashed-section">
                <div class="d-flex justify-content-between mb-2">
                    <span class="muted">Durasi Parkir:</span>
                    <strong>{{ $transaksi->durasi_jam }} Jam</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="muted">Tarif Per Jam:</span>
                    <span>Rp {{ number_format($transaksi->tarif_per_jam,0,',','.') }}</span>
                </div>
            </div>

            <div class="total-box">
                <div class="muted small mb-1">TOTAL BIAYA</div>
                <div class="h3 text-success fw-bold">
                    Rp {{ number_format($transaksi->biaya_total,0,',','.') }}
                </div>
            </div>

            <div class="text-center text-muted small mt-3">
                <p>Terima kasih telah menggunakan layanan kami</p>
                <p>Tanggal Cetak: {{ now()->format('d/m/Y H:i:s') }}</p>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button onclick="window.print()" class="btn btn-primary flex-fill">🖨️ Cetak Struk</button>

                @if(!empty($needsConfirm))
                    <form id="confirmForm" method="POST" action="{{ route('petugas.confirmCheckout', $transaksi->id_parkir) }}" class="flex-fill m-0">
                        @csrf
                        <button type="button" onclick="confirmCheckout()" class="btn btn-success w-100">
                            ✅ Konfirmasi & Selesaikan
                        </button>
                    </form>
                @else
                    <a href="/petugas/transaksi" class="btn btn-secondary flex-fill text-center">Kembali</a>
                @endif
            </div>
        </div>
    </div>
<script>
function confirmCheckout() {
    Swal.fire({
        title: 'Selesaikan Parkir?',
        text: 'Transaksi akan ditutup dan pembayaran dicatat',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Selesaikan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('confirmForm').submit();
        }
    });
}
</script>

@endsection

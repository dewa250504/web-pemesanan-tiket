@extends('layout')

@section('content')
<div class="container mt-4">
    <h3>Pembayaran</h3>
    <div class="row mt-3">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header bg-warning text-dark">Rincian Pesanan</div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr><td>Jenis Tiket</td><td>: {{ $data->jenis_tiket }}</td></tr>
                        <tr><td>Harga</td><td>: Rp {{ number_format($data->harga, 0, ',', '.') }}</td></tr>
                        <tr><td>Lokasi</td><td>: {{ $data->lokasi }}</td></tr>
                        <tr><td>Nama Pemesan</td><td>: {{ $data->nama }}</td></tr>
                        <tr><td>No. HP</td><td>: {{ $data->hp }}</td></tr>
                        <tr><td>Alamat</td><td>: {{ $data->alamat }}</td></tr>
                    </table>
                    <hr>
                    <div class="text-center p-3 bg-light border rounded">
                        <p class="mb-1">Silakan transfer ke Bank <strong>{{ $data->bank }}</strong>:</p>
                        <h2 class="text-primary">{{ $rekening }}</h2>
                        <small class="text-muted">Pastikan nominal transfer sesuai.</small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Konfirmasi</h5>
                    <p class="small text-muted">Jika sudah melakukan transfer, silakan klik tombol di bawah untuk menyelesaikan pesanan.</p>
                    
                    <form action="{{ route('tiket.proses_bayar', $data->id) }}" method="POST">
                        @csrf
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-check-circle me-1"></i> Saya Sudah Bayar
                            </button>
                            <a href="{{ route('ticket') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
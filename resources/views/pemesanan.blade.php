@extends('layout')

@section('content')
<div class="container mt-4">
    <h3>Form Pemesanan</h3>
    <div class="card mt-3">
        <div class="card-body">
            <div class="alert alert-info">
                Anda memilih: <strong>Tiket {{ $jenis }}</strong> (Rp {{ number_format($harga, 0, ',', '.') }})
            </div>
            
            <form action="{{ route('tiket.store_tiket') }}" method="POST">
                @csrf
                <input type="hidden" name="jenis_tiket" value="{{ $jenis }}">
                <input type="hidden" name="harga" value="{{ $harga }}">

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" required placeholder="Masukkan Nama">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="number" class="form-control" name="hp" required placeholder="08xxxxxxxx">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" name="alamat" rows="2" required placeholder="Alamat Lengkap"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pilih Lokasi</label>
                    <select class="form-select" name="lokasi" required>
                        <option value="" selected disabled>-- Pilih Lokasi --</option>
                        <option value="Bukit Cinta">Bukit Cinta</option>
                        <option value="Bukit Kangkong">Bukit Kangkong</option>
                        <option value="Sabana">Sabana</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select class="form-select" name="bank" required>
                        <option value="" selected disabled>-- Pilih Bank --</option>
                        <option value="BCA">Bank BCA</option>
                        <option value="Mandiri">Bank Mandiri</option>
                        <option value="BNI">Bank BNI</option>
                    </select>
                </div>
                
                <a href="{{ route('ticket') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Bayar</button>
            </form>
        </div>
    </div>
</div>
@endsection
@extends('layout')

@section('content')
<div class="container mt-4">
    <h3>Riwayat Pemesanan</h3>
    <div class="card mt-3">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Tiket</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->jenis_tiket }} <br> (Rp {{ number_format($item->harga, 0, ',', '.') }})</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>
                            @if($item->status == 'Lunas')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum Bayar</span>
                            @endif
                        </td>
                        <td>
                            @if($item->bukti_bayar)
                                <a href="{{ asset('uploads/' . $item->bukti_bayar) }}" target="_blank" class="btn btn-sm btn-info text-white">Lihat</a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada riwayat pemesanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
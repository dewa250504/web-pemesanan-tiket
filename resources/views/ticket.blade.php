@extends('layout')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 fw-bold text-uppercase"><i class="fas fa-ticket-alt me-2"></i>Pilih Jenis Tiket</h3>
    
    <div class="row">
        <div class="col-md-12 mb-3">
            <a href="{{ route('tiket.create', ['jenis' => 'Reguler']) }}" style="text-decoration: none; color: inherit;">
                <div class="card p-4 shadow-sm border-0 ticket-card" 
                     style="cursor: pointer; 
                            /* Background Gambar dengan Transparansi Putih 50% */
                            background-image: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)), url('{{ asset('images/pemandangan.jpg') }}');
                            background-size: cover;
                            background-position: center;">
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary text-white shadow-sm" 
                             style="width: 60px; height: 60px; margin-right: 20px; z-index: 2;">
                            <i class="fas fa-hiking fa-2x"></i>
                        </div>
                        
                        <div class="flex-grow-1" style="z-index: 2;">
                            <h4 class="mb-1 fw-bold text-dark">Tiket Reguler Bromo</h4>
                            <p class="mb-0 text-dark fw-semibold">Akses masuk kawasan Bromo Tengger Semeru.</p>
                        </div>
                        
                        <div class="text-end" style="z-index: 2;">
                            <small class="text-dark fw-bold d-block">Harga per orang</small>
                            <span class="h4 fw-bolder text-dark">Rp 50.000</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-12">
            <a href="{{ route('tiket.create', ['jenis' => 'VIP']) }}" style="text-decoration: none; color: inherit;">
                <div class="card p-4 shadow-sm border-0 ticket-card" 
                     style="cursor: pointer; 
                            background-image: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)), url('{{ asset('images/pemandangan.jpg') }}');
                            background-size: cover;
                            background-position: center;">
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-warning text-dark shadow-sm" 
                             style="width: 60px; height: 60px; margin-right: 20px; z-index: 2;">
                            <i class="fas fa-crown fa-2x"></i>
                        </div>
                        
                        <div class="flex-grow-1" style="z-index: 2;">
                            <h4 class="mb-1 fw-bold text-dark">Tiket VIP Bromo</h4>
                            <p class="mb-0 text-dark fw-semibold">Akses prioritas + Spot foto eksklusif.</p>
                        </div>
                        
                        <div class="text-end" style="z-index: 2;">
                            <small class="text-dark fw-bold d-block">Harga per orang</small>
                            <span class="h4 fw-bolder text-dark">Rp 80.000</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<style>
    .ticket-card {
        transition: all 0.3s ease;
        border: 2px solid transparent !important; 
    }
    .ticket-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(233, 228, 228, 1) !important;
        background-image: linear-gradient(rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.3)), url('{{ asset('images/pemandangan.jpg') }}') !important;
        border: 2px solid #0d6efd !important; 
    }
</style>
@endsection
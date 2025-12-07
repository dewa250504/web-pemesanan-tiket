@extends('layout')

@section('content')
<div class="custom-card">
    <h4 class="text-primary fw-bold mb-3">Jasa tour and guide (Home)</h4>
    <p class="text-secondary">
        lepaskan diri anda sejenak dari rutinitas yang padat dan biarkan diri anda terbuai dalam keindahan alam yang menakjubkan. Nikmati pemandangan yang memukau, udara segar, dan ketenangan yang hanya bisa ditemukan di tempat-tempat wisata terbaik. Jadikan setiap momen liburan anda sebagai kenangan indah yang tak terlupakan.
    </p>
    <button class="btn btn-secondary">Detail</button>
</div>

<div class="custom-card">
    <div class="row">
        <div class="col-md-3">
            <img src="{{ asset('images/pemandangan.jpg') }}" alt="Gambar Wisata" class="img-wisata">
            <small class="text-muted d-block mt-1">Gambar Wisata</small>
        </div>
        <div class="col-md-9">
            <h4 class="text-primary fw-bold">Taman Nasional Bromo Tengger Semeru</h4>
            <p class="text-secondary">
                temukan keindahan alam yang memukau di destinasi wisata terbaik kami. pegunungan yang menakjubkan, setiap tempat menawarkan pengalaman unik yang akan membuat liburan anda tak terlupakan. Jelajahi keajaiban alam, nikmati aktivitas seru, dan ciptakan kenangan indah bersama orang-orang tercinta.
            </p>
            <button class="btn btn-secondary">Detail</button>
        </div>
    </div>
</div>
@endsection
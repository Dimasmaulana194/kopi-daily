@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center" data-aos="fade-down">
            <h1 class="mb-4 display-4 fw-bold">Tentang Kopi Daily</h1>
            <p class="lead mb-4">
                Kopi Daily adalah kedai kopi yang berdedikasi menyajikan pengalaman minum kopi terbaik
                dengan biji kopi pilihan dari seluruh Nusantara.
            </p>
        </div>
    </div>
    <div class="row my-5">
        <div class="col-md-4 text-center mb-4" data-aos="fade-up" data-aos-delay="100">
            <div class="icon-wrapper mb-3 shadow-sm">
                <i class="fas fa-seedling fa-3x text-primary"></i>
            </div>
            <h4 class="fw-bold">Biji Kopi Pilihan</h4>
            <p class="text-muted">Kami memilih biji kopi terbaik dari petani lokal di Aceh, Toraja, dan Flores.</p>
        </div>
        <div class="col-md-4 text-center mb-4" data-aos="fade-up" data-aos-delay="200">
            <div class="icon-wrapper mb-3 shadow-sm">
                <i class="fas fa-heart fa-3x text-primary"></i>
            </div>
            <h4 class="fw-bold">Dibuat dengan Cinta</h4>
            <p class="text-muted">Setiap cangkir dibuat dengan penuh perhatian oleh barista berpengalaman kami.</p>
        </div>
        <div class="col-md-4 text-center mb-4" data-aos="fade-up" data-aos-delay="300">
            <div class="icon-wrapper mb-3 shadow-sm">
                <i class="fas fa-users fa-3x text-primary"></i>
            </div>
            <h4 class="fw-bold">Komunitas Kopi</h4>
            <p class="text-muted">Bergabunglah dengan komunitas pecinta kopi kami dan temukan teman baru.</p>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-8" data-aos="zoom-in">
            <div class="card border-0 shadow-lg modern-card rounded-3">
                <div class="card-body text-center p-5">
                    <h4 class="fw-bold mb-4">Kunjungi Kami</h4>
                    <p class="mb-2"><i class="fas fa-map-marker-alt text-primary me-2"></i> Jl. Kopi No. 1, Jakarta Selatan</p>
                    <p class="mb-2"><i class="fas fa-clock text-primary me-2"></i> Senin - Minggu: 07.00 - 22.00 WIB</p>
                    <p class="mb-2"><i class="fas fa-phone text-primary me-2"></i> +62 812-3456-7890</p>
                    <p class="mb-0"><i class="fas fa-envelope text-primary me-2"></i> hello@kopidaily.id</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

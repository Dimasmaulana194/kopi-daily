@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="hero-section text-center">
    <div class="container" data-aos="zoom-in">
        <h1 class="display-3 fw-bold">Selamat Datang di <span class="text-warning">Kopi Daily</span></h1>
        <p class="lead mb-4">Nikmati secangkir kopi berkualitas dengan suasana yang nyaman</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('menu') }}" class="btn btn-primary btn-lg px-5">Lihat Menu</a>
            <a href="{{ route('reservasi.create') }}" class="btn btn-outline-light btn-lg px-5">Reservasi Meja</a>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100 text-center border-0 shadow-lg modern-card">
                <div class="card-body p-4">
                    <div class="icon-wrapper mb-3">
                        <i class="fas fa-coffee fa-3x text-primary"></i>
                    </div>
                    <h5 class="card-title fw-bold">Kopi Berkualitas</h5>
                    <p class="card-text text-muted">Bijih kopi pilihan dari berbagai daerah terbaik di Indonesia</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card h-100 text-center border-0 shadow-lg modern-card">
                <div class="card-body p-4">
                    <div class="icon-wrapper mb-3">
                        <i class="fas fa-wifi fa-3x text-primary"></i>
                    </div>
                    <h5 class="card-title fw-bold">Free Wi-Fi</h5>
                    <p class="card-text text-muted">Nikmati kopi sambil bekerja atau bersantai dengan fasilitas Wi-Fi gratis</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card h-100 text-center border-0 shadow-lg modern-card">
                <div class="card-body p-4">
                    <div class="icon-wrapper mb-3">
                        <i class="fas fa-music fa-3x text-primary"></i>
                    </div>
                    <h5 class="card-title fw-bold">Live Music</h5>
                    <p class="card-text text-muted">Hiburan musik akustik setiap akhir pekan</p>
                </div>
            </div>
        </div>
    </div>

    @if($featuredMenus->count() > 0)
    <div class="mt-5 pt-5" data-aos="fade-up">
        <h2 class="text-center mb-5 fw-bold section-title">Menu Pilihan Kami</h2>
        <div class="row">
            @foreach($featuredMenus as $menu)
            <div class="col-md-4 mb-4" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="card h-100 shadow-sm border-0 menu-card">
                    <div class="overflow-hidden">
                        <img src="{{ $menu->image ? asset($menu->image) : 'https://via.placeholder.com/300x200?text=Kopi+Daily' }}" class="card-img-top hover-zoom" alt="{{ $menu->name }}" style="height: 250px; object-fit: cover;">
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold">{{ $menu->name }}</h5>
                        <p class="card-text text-muted mb-4">{{ Str::limit($menu->description, 80) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <h5 class="text-primary fw-bold mb-0">Rp {{ number_format($menu->price, 0, ',', '.') }}</h5>
                            <form action="{{ route('cart.add', $menu) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary rounded-pill">
                                    <i class="fas fa-cart-plus"></i> Tambah
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('menu') }}" class="btn btn-outline-primary btn-lg px-5 rounded-pill">Lihat Semua Menu</a>
        </div>
    </div>
    @endif
</div>

<style>
    .modern-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .modern-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 15px 45px rgba(0,0,0,0.1) !important;
    }
    .hover-zoom {
        transition: transform 0.5s ease;
    }
    .menu-card:hover .hover-zoom {
        transform: scale(1.1);
    }
    .section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 3px;
        background: #2c1810;
        margin: 15px auto 0;
    }
    .display-3 {
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    .hero-section {
        padding: 180px 0;
    }
</style>
@endsection
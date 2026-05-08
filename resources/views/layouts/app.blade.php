<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kopi Daily - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: #f9f7f4;
        }
        
        .navbar {
            background: rgba(44, 24, 16, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.2);
            padding: 15px 0;
            transition: all 0.3s;
        }
        
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .navbar-brand:hover img {
            transform: rotate(15deg) scale(1.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #ffd700 !important;
            display: flex;
            align-items: center;
        }
        
        .navbar-brand i {
            color: #ffd700;
        }
        
        .nav-link {
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            color: #ffd700 !important;
            transform: translateY(-2px);
        }
        
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1442512595331-e89e73853f31?ixlib=rb-4.0.3');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 150px 0;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .card-img-top {
            height: 250px;
            object-fit: cover;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #2c1810 0%, #3a251a 100%);
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: scale(1.05);
            background: linear-gradient(135deg, #3a251a 0%, #4a3528 100%);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #2d6a4f 0%, #40916c 100%);
            border: none;
            border-radius: 25px;
        }
        
        footer {
            background: linear-gradient(135deg, #2c1810 0%, #1a0f0a 100%);
            color: white;
            padding: 50px 0;
            margin-top: 50px;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .cart-badge {
            font-size: 0.7rem;
            background: #ff4444;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        html {
            scroll-behavior: smooth;
        }

        .nav-pills .nav-link.active {
            background-color: #2c1810;
        }

        .nav-pills .nav-link {
            color: #2c1810;
        }

        .icon-wrapper {
            width: 80px;
            height: 80px;
            background: #fdf5e6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            transition: all 0.3s;
        }

        .modern-card:hover .icon-wrapper {
            background: #2c1810;
        }

        .modern-card:hover .icon-wrapper i {
            color: #ffd700 !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                <i class="fas fa-mug-hot" style="display: none;"></i>
                <span>Kopi Daily</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('menu') }}"><i class="fas fa-coffee"></i> Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('reservasi.create') }}"><i class="fas fa-calendar-alt"></i> Reservasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}"><i class="fas fa-info-circle"></i> About</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge" id="cart-count">
                                0
                            </span>
                        </a>
                    </li>
                    @auth
                        @if(auth()->user()->is_admin)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </li>
                        @endif
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a></li>
                            </ul>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-light" href="{{ route('login') }}">
                                <i class="fas fa-user-lock"></i> Admin Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-mug-hot"></i> Kopi Daily</h5>
                    <p>Nikmati secangkir kopi berkualitas dengan suasana yang nyaman dan pelayanan terbaik.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Jam Operasional</h5>
                    <p>Senin - Minggu: 08:00 - 22:00</p>
                    <h5>Lokasi</h5>
                    <p>Jl. Kopi Nomor 123, Jakarta</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Kontak Kami</h5>
                    <p><i class="fab fa-instagram"></i> @kopi_daily</p>
                    <p><i class="fab fa-facebook"></i> Kopi Daily</p>
                    <p><i class="fab fa-whatsapp"></i> +62 812-3456-7890</p>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center">
                <p>&copy; 2024 Kopi Daily. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        function updateCartCount() {
            $.get('/cart/count', function(data) {
                $('#cart-count').text(data.count);
            }).fail(function() {
                console.log('Cart count update failed');
            });
        }
        $(document).ready(function() {
            updateCartCount();
            AOS.init({
                duration: 1000,
                once: true,
                offset: 100
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
@extends('layouts.app')

@section('title', 'Menu Kopi Daily')

@section('content')
<div class="container my-5 fade-in">
    <div class="text-center mb-5" data-aos="fade-down">
        <h1 class="display-4 fw-bold">Menu Kami</h1>
        <p class="lead text-muted">Pilihan terbaik untuk menemani hari Anda</p>
        <div class="divider mx-auto" style="width: 50px; height: 3px; background: #2c1810;"></div>
    </div>
    
    @if($categories->count() > 0)
        <ul class="nav nav-pills justify-content-center mb-5" id="menuTab" role="tablist" data-aos="fade-up">
            <li class="nav-item" role="presentation">
                <button class="nav-link active px-4 rounded-pill" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
                    Semua
                </button>
            </li>
            @foreach($categories as $category)
            <li class="nav-item" role="presentation">
                <button class="nav-link px-4 rounded-pill" data-bs-toggle="tab" data-bs-target="#cat{{ $category->id }}" type="button" role="tab">
                    {{ $category->name }}
                </button>
            </li>
            @endforeach
        </ul>
        
        <div class="tab-content">
            <div class="tab-pane fade show active" id="all" role="tabpanel">
                <div class="row">
                    @foreach($menus as $menu)
                        <div class="col-md-4 mb-4">
                            @include('components.menu-card', ['menu' => $menu])
                        </div>
                    @endforeach
                </div>
            </div>
            
            @foreach($categories as $category)
                <div class="tab-pane fade" id="cat{{ $category->id }}" role="tabpanel">
                    <div class="row">
                        @foreach($menus->where('category_id', $category->id) as $menu)
                            <div class="col-md-4 mb-4">
                                @include('components.menu-card', ['menu' => $menu])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center">
            <p>Belum ada menu tersedia.</p>
        </div>
    @endif
</div>
@endsection
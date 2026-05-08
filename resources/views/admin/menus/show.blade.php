@extends('layouts.app')

@section('title', 'Detail Menu')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="{{ $menu->image ?? 'https://via.placeholder.com/300' }}" class="img-fluid rounded-start h-100 object-fit-cover" alt="{{ $menu->name }}">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h4 class="card-title mb-0">{{ $menu->name }}</h4>
                                @if($menu->is_available)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </div>
                            
                            <p class="text-muted mb-3"><i class="fas fa-tag"></i> {{ $menu->category->name ?? 'Tanpa Kategori' }}</p>
                            
                            <h5 class="text-primary mb-3">Rp {{ number_format($menu->price, 0, ',', '.') }}</h5>
                            
                            <p class="card-text">{{ $menu->description ?? 'Tidak ada deskripsi.' }}</p>
                            
                            <div class="mt-4 pt-3 border-top">
                                <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                                <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

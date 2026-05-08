@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Checkout</h1>
    
    <div class="row">
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>No. Telepon</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="address" class="form-control" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <h5>Pesanan Anda</h5>
                    @foreach($cartItems as $item)
                    <div class="mb-2">
                        {{ $item->menu->name }} x{{ $item->quantity }} 
                        = Rp {{ number_format($item->menu->price * $item->quantity, 0, ',', '.') }}
                    </div>
                    @endforeach
                    <hr>
                    <h6>Total: Rp {{ number_format($total, 0, ',', '.') }}</h6>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
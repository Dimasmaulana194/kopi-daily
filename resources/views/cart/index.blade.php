@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Keranjang Belanja</h1>
    
    @if($cartItems->count() > 0)
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    @foreach($cartItems as $item)
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4">
                            <strong>{{ $item->menu->name }}</strong>
                        </div>
                        <div class="col-md-3">
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" 
                                       class="form-control" style="width: 80px;" onchange="this.form.submit()">
                            </form>
                        </div>
                        <div class="col-md-3">
                            Rp {{ number_format($item->menu->price * $item->quantity, 0, ',', '.') }}
                        </div>
                        <div class="col-md-2">
                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <hr>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5>Ringkasan Belanja</h5>
                    <table class="table">
                        <tr>
                            <td>Total Item:</td>
                            <td class="text-end">{{ $cartItems->sum('quantity') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Total Harga:</strong></td>
                            <td class="text-end"><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
                        </tr>
                    </table>
                    <a href="{{ route('checkout') }}" class="btn btn-success w-100">
                        Lanjut ke Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-info">
        Keranjang Anda kosong. <a href="{{ route('menu') }}">Lihat Menu</a>
    </div>
    @endif
</div>
@endsection
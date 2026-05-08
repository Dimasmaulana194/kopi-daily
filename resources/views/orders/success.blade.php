@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7 text-center">
            <div class="card shadow">
                <div class="card-body p-5">
                    <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
                    <h2 class="mb-2">Pesanan Berhasil!</h2>
                    <p class="text-muted mb-4">Terima kasih, pesanan Anda telah kami terima.</p>

                    <div class="alert alert-light text-start">
                        <p class="mb-1"><strong>Nomor Pesanan:</strong> {{ $order->order_number }}</p>
                        <p class="mb-1"><strong>Nama:</strong> {{ $order->customer_name }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ $order->email }}</p>
                        <p class="mb-0"><strong>Status:</strong>
                            <span class="badge bg-warning">{{ ucfirst($order->status) }}</span>
                        </p>
                    </div>

                    <h5 class="mt-4 mb-3">Rincian Pesanan</h5>
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Menu</th>
                                <th>Qty</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->menu->name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2"><strong>Total</strong></td>
                                <td><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>

                    <a href="{{ route('menu') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-arrow-left"></i> Kembali ke Menu
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

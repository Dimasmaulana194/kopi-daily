@extends('layouts.app')

@section('title', 'Reservasi Meja')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Form Reservasi Meja</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('reservasi.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label>Nama</label>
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
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label>Tanggal</label>
                                    <input type="date" name="reservation_date" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label>Jam</label>
                                    <input type="time" name="reservation_time" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Jumlah Orang</label>
                            <input type="number" name="number_of_people" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Permintaan Khusus</label>
                            <textarea name="special_request" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Reservasi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
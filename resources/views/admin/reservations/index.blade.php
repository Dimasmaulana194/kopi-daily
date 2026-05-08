@extends('layouts.app')

@section('title', 'Manajemen Reservasi')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">Manajemen Reservasi</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kontak</th>
                            <th>Waktu Reservasi</th>
                            <th>Jumlah Orang</th>
                            <th>Catatan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $index => $reservation)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $reservation->customer_name }}</strong>
                            </td>
                            <td>
                                <small>
                                    <i class="fas fa-phone"></i> {{ $reservation->phone }}<br>
                                    <i class="fas fa-envelope"></i> {{ $reservation->email }}
                                </small>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') }}<br>
                                <strong>{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }} WIB</strong>
                            </td>
                            <td>{{ $reservation->number_of_people }} Orang</td>
                            <td>
                                <small class="text-muted">{{ $reservation->special_request ?? '-' }}</small>
                            </td>
                            <td>
                                @if($reservation->status == 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($reservation->status == 'confirmed')
                                    <span class="badge bg-success">Dikonfirmasi</span>
                                @else
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.reservations.status', $reservation) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <div class="input-group input-group-sm">
                                        <select name="status" class="form-select" onchange="this.form.submit()">
                                            <option value="pending" {{ $reservation->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="confirmed" {{ $reservation->status == 'confirmed' ? 'selected' : '' }}>Konfirmasi</option>
                                            <option value="cancelled" {{ $reservation->status == 'cancelled' ? 'selected' : '' }}>Batal</option>
                                        </select>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada data reservasi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

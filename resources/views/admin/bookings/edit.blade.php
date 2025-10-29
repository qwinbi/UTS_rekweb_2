@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold text-warning">Edit Booking</h2>
    <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>User</label>
            <select name="user_id" class="form-control">
                @foreach($users as $u)
                    <option value="{{ $u->id }}" {{ $booking->user_id == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Paket Wisata</label>
            <select name="package_id" class="form-control">
                @foreach($packages as $p)
                    <option value="{{ $p->id }}" {{ $booking->package_id == $p->id ? 'selected' : '' }}>{{ $p->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Booking</label>
            <input type="date" name="booking_date" value="{{ $booking->booking_date }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Jumlah Orang</label>
            <input type="number" name="jumlah_orang" value="{{ $booking->jumlah_orang }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Total Harga</label>
            <input type="number" name="total_harga" value="{{ $booking->total_harga }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="canceled" {{ $booking->status == 'canceled' ? 'selected' : '' }}>Canceled</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

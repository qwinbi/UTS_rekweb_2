@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold text-success">Tambah Booking</h2>
    <form action="{{ route('admin.bookings.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>User</label>
            <select name="user_id" class="form-control">
                @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Paket Wisata</label>
            <select name="package_id" class="form-control">
                @foreach($packages as $p)
                    <option value="{{ $p->id }}">{{ $p->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Booking</label>
            <input type="date" name="booking_date" class="form-control">
        </div>

        <div class="mb-3">
            <label>Jumlah Orang</label>
            <input type="number" name="jumlah_orang" class="form-control">
        </div>

        <div class="mb-3">
            <label>Total Harga</label>
            <input type="number" name="total_harga" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="canceled">Canceled</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

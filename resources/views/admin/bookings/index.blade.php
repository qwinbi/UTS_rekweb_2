@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="fw-bold text-primary">Daftar Booking</h2>
    <a href="{{ route('admin.bookings.create') }}" class="btn btn-success mb-3">Tambah Booking</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Paket</th>
                <th>Tanggal</th>
                <th>Jumlah Orang</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $b)
            <tr>
                <td>{{ $b->id }}</td>
                <td>{{ $b->user->name }}</td>
                <td>{{ $b->package->title }}</td>
                <td>{{ $b->booking_date }}</td>
                <td>{{ $b->jumlah_orang }}</td>
                <td>Rp{{ number_format($b->total_harga, 0, ',', '.') }}</td>
                <td>{{ ucfirst($b->status) }}</td>
                <td>
                    <a href="{{ route('admin.bookings.edit', $b->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.bookings.destroy', $b->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

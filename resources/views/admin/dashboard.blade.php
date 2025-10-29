@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container mt-5">
    <h1 class="text-primary fw-bold mb-4">
        Selamat Datang, {{ auth()->user()->name ?? 'Admin' }} 👋
    </h1>

    <!-- Alert -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Menu Admin -->
    <div class="card shadow-sm p-4">
        <h3 class="mb-3">Menu Admin</h3>

        <div class="d-flex flex-column gap-2">
            <!-- CRUD Paket Wisata -->
            <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-primary text-start">
                📦 Kelola Paket Wisata
            </a>

            <!-- CRUD Booking -->
            @if (Route::has('admin.bookings.index'))
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-success text-start">
                🧾 Kelola Booking
            </a>
            @endif

            <!-- Logout -->
            <a href="#"
               class="btn btn-danger text-start"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               🚪 Logout
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>
</div>
@endsection
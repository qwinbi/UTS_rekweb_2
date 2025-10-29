@extends('layouts.app')

@section('title', 'Beranda | Vielunaid Travel')

@section('content')
<div class="container text-center mt-5">
    <!-- Hero Section -->
    <div class="py-5">
        <h1 class="fw-bold text-danger mb-3">✨ Selamat Datang di Vielunaid Travel ✨</h1>
        <p class="lead text-muted mb-4">
            Temukan pengalaman wisata terbaik di Yogyakarta.  
            Jelajahi alam, budaya, dan kuliner dengan paket hemat & lengkap!
        </p>

        <!-- Tombol Aksi -->
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('packages.index') }}" class="btn btn-outline-danger btn-lg">
                🎒 Lihat Paket Wisata
            </a>
            <a href="{{ route('login') }}" class="btn btn-danger btn-lg">
                🔑 Masuk
            </a>
        </div>
    </div>

    <!-- Section Tambahan (opsional) -->
    <div class="mt-5">
        <h3 class="fw-bold mb-3">Kenapa Pilih Vielunaid?</h3>
        <div class="row justify-content-center">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm p-3">
                    <h5>🚌 Transport Nyaman</h5>
                    <p class="text-muted small">Armada lengkap & ber-AC untuk setiap perjalanan.</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm p-3">
                    <h5>🏨 Penginapan Terbaik</h5>
                    <p class="text-muted small">Kerjasama dengan hotel pilihan di pusat kota.</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm p-3">
                    <h5>💰 Harga Bersahabat</h5>
                    <p class="text-muted small">Nikmati liburan hemat tanpa kompromi kualitas.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
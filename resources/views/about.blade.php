@extends('layouts.app')

@section('title', 'Tentang | Vielunaid Travel')

@section('content')
<div class="container text-center py-5">
    <h1 class="fw-bold text-danger mb-4">Tentang Pembuat Website</h1>
    
    <div class="card shadow-lg border-0 mx-auto p-4" style="max-width: 500px;">
        <div class="card-body">
            <h4 class="fw-bold mb-3">Syarifatul Azkiya Alganjari</h4>
            <p class="text-muted mb-1">NIM: <strong>241011701321</strong></p>
            <p class="text-muted mb-3">Universitas Pamulang</p>

            <hr>

            <p class="text-secondary">
                Website ini dibuat sebagai proyek untuk sistem web travel berbasis Laravel.  
                Tujuannya adalah untuk membantu pengguna menemukan dan memesan paket wisata dengan mudah dan cepat.
            </p>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('home') }}" class="btn btn-outline-danger">
            ⬅ Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
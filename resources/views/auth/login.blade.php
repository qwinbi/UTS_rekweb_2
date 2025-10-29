@extends('layouts.app')

@section('title', 'Login | Vielunaid Travel')

@section('content')
<div class="d-flex justify-content-center align-items-center min-vh-100 bg-light">
    <div class="card shadow-lg p-4 border-0" style="max-width: 400px; width: 100%;">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-danger">🔑 Masuk ke Akun Anda</h3>
            <p class="text-muted small mb-0">Silakan login untuk melanjutkan</p>
        </div>

        {{-- Pesan Error --}}
        @if(session('error'))
            <div class="alert alert-danger py-2">{{ session('error') }}</div>
        @endif

        {{-- Validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger py-2">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Form Login --}}
        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Alamat Email</label>
                <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-danger w-100 fw-semibold">Masuk</button>
        </form>
    </div>
</div>
@endsection
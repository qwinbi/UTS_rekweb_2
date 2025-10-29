@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="text-center mb-4 fw-bold">Paket Wisata Jogja</h2>

    <div class="row">
        @foreach ($packages as $package)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <img src="{{ asset('images/' . $package->image) }}" class="card-img-top" alt="{{ $package->name }}">
                <div class="card-body text-center">
                    <h5 class="card-title fw-bold">{{ $package->name }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($package->description, 100) }}</p>
                    <a class="navbar-brand fw-bold text-danger" href="{{ route('packages.index') }}">🏰 Jogja Travel</a>
                        📌 Detail Paket
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection

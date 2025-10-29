@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <img src="{{ asset('images/' . $package->image) }}" class="img-fluid rounded shadow-sm" alt="{{ $package->name }}">
        </div>
        <div class="col-md-6 d-flex flex-column justify-content-center">
            <h2 class="fw-bold mb-3">{{ $package->name }}</h2>
            <p>{{ $package->description }}</p>
            <h4 class="text-danger fw-bold">Rp {{ number_format($package->price, 0, ',', '.') }}</h4>
            <p class="text-muted">Durasi: {{ $package->duration }}</p>
            <a href="#" class="btn btn-danger mt-3">Pesan Sekarang</a>
        </div>
    </div>

    {{-- Fasilitas --}}
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-danger text-white fw-bold">
            🏰 Fasilitas Paket Wisata Jogja: {{ $package->name }}
        </div>
        <div class="card-body">
            <ul class="mb-0">
                @foreach ($package->facilities as $facility)
                    <li>{{ $facility->name }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- Itinerary --}}
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-danger text-white fw-bold">
            📅 Itinerary {{ $package->duration }}
        </div>
        <div class="card-body">
            @foreach ($package->itineraries as $itinerary)
                <h6 class="fw-bold">{{ $itinerary->title }}</h6>
                <pre style="white-space: pre-wrap">{{ $itinerary->time_activity }}</pre>
                @if(!$loop->last)
                    <hr>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Biaya di Luar Paket --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-danger text-white fw-bold">
            💡 Biaya Tambahan
        </div>
        <div class="card-body">
            <ul class="mb-0">
                @foreach ($package->extraCosts as $extra)
                    <li>{{ $extra->name }} - Rp {{ number_format($extra->price, 0, ',', '.') }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection

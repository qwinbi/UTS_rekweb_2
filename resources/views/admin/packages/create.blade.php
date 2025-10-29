@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">{{ isset($package) ? 'Edit' : 'Tambah' }} Paket Wisata</h2>

    <form action="{{ isset($package) ? route('admin.packages.update', $package->id) : route('admin.packages.store') }}" method="POST">
        @csrf
        @if(isset($package))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label class="form-label">Nama Paket</label>
            <input type="text" name="name" class="form-control" value="{{ $package->name ?? old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Destinasi</label>
            <input type="text" name="destination" class="form-control" value="{{ $package->destination ?? old('destination') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control">{{ $package->description ?? old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar (nama file)</label>
            <input type="text" name="image" class="form-control" value="{{ $package->image ?? old('image') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="price" class="form-control" value="{{ $package->price ?? old('price') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Durasi</label>
            <input type="text" name="duration" class="form-control" value="{{ $package->duration ?? old('duration') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="active" {{ (isset($package) && $package->status=='active') ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ (isset($package) && $package->status=='inactive') ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button class="btn btn-success">{{ isset($package) ? 'Update' : 'Simpan' }}</button>
    </form>
</div>
@endsection

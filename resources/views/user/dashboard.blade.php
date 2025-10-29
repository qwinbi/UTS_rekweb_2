@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
    <h1 class="fw-bold text-primary">Halo, {{ auth()->user()->name }} (User)</h1>

    <form action="{{ route('logout') }}" method="POST" class="mt-3">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
</div>
@endsection

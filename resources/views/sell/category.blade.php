@extends('layouts.frontapp')

@section('title', 'Sell Your ' . $category->name . ' - Fix or Flip')
@section('meta_description', 'Get instant cash for your ' . strtolower($category->name) . '. Choose your brand and get the best trade-in value.')
@section('meta_keywords', 'sell ' . strtolower($category->name) . ', trade-in, instant cash, device selling')

@section('content')
<div class="container mt-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('sell.index') }}">Sell Devices</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
        </ol>
    </nav>

    <div class="text-center mb-5">
        <h1 class="fw-bold"><span class="green-text">Choose Your</span> {{ $category->name }} Brand</h1>
        <p class="text-muted">Select your device brand to see available models</p>
    </div>

    <div class="row g-4 justify-content-center mb-5">
        @foreach($brands as $brand)
        <div class="col-6 col-md-3">
            <a href="{{ route('sell.brand.step', $brand->slug) }}" class="text-decoration-none">
                <div class="brand-card h-100 p-4 text-center border rounded-3" style="cursor: pointer; transition: all 0.3s ease;">
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $brand->image) }}" alt="{{ $brand->name }}" class="img-fluid" style="height: 60px; object-fit: contain;">
                    </div>
                    <h6 class="fw-bold text-dark">{{ $brand->name }}</h6>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    <div class="text-center">
        <a href="{{ route('sell.index') }}" class="btn btn-outline-dark">Back to Categories</a>
    </div>
</div>

<style>
.brand-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    border-color: #28a745;
}

.device-card:hover {
    background-color: #f8f9fa;
    border-color: #28a745;
}

.breadcrumb a {
    color: #28a745;
    text-decoration: none;
}

.breadcrumb a:hover {
    text-decoration: underline;
}
</style>
@endsection

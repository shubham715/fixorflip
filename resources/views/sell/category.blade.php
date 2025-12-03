@extends('layouts.frontapp')

@section('title', 'Sell Your ' . $category->name . ' - Fix or Flip')
@section('meta_description', 'Get instant cash for your ' . strtolower($category->name) . '. Choose your brand and get the best trade-in value.')
@section('meta_keywords', 'sell ' . strtolower($category->name) . ', trade-in, instant cash, device selling')

@section('content')
<style>
.brand-card {
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid #e0e0e0 !important;
}

.brand-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    border-color: #1a5d24 !important;
}

.green-text {
    color: #1a5d24;
}

.breadcrumb a {
    color: #1a5d24;
    text-decoration: none;
}

.breadcrumb a:hover {
    text-decoration: underline;
    color: #91be40;
}

.btn-back {
    background: linear-gradient(135deg, #1a5d24 0%, #91be40 100%);
    color: white;
    border: none;
    padding: 12px 40px;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.btn-back:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(26, 93, 36, 0.3);
    color: white;
}

.page-container {
    padding-top: 3rem;
    padding-bottom: 3rem;
}
</style>

<div class="container page-container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('sell.index') }}">Sell Devices</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
        </ol>
    </nav>

    <div class="text-center mb-5">
        <h1 class="fw-bold"><span class="green-text">Choose Your</span> {{ $category->name }} Brand</h1>
        <p class="text-muted fs-5">Select your device brand to see available models</p>
    </div>

    <div class="row g-4 justify-content-center mb-5">
        @foreach($brands as $brand)
        <div class="col-6 col-md-3">
            <a href="{{ route('sell.brand.step', $brand->slug) }}" class="text-decoration-none">
                <div class="brand-card h-100 p-4 text-center border rounded-3">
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
        <a href="{{ route('sell.index') }}" class="btn-back">
            <i class="bx bx-arrow-back me-2"></i>Back to Categories
        </a>
    </div>
</div>

@endsection

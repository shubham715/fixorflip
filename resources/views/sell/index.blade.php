@extends('layouts.frontapp')

@section('title', 'Sell Your Tech - Fix or Flip')
@section('meta_description', 'Get instant cash for your device. Choose your category and get the best trade-in value.')
@section('meta_keywords', 'sell device, trade-in, instant cash, device selling')

@section('content')
<div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold"><span class="green-text">Select Your Tech</span> To Sell</h1>
        <p class="text-muted">Choose your device category to get started</p>
    </div>

    <div class="row g-4 justify-content-center">
        @foreach($categories as $category)
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="category-card h-100 p-4 text-center border rounded-3" onclick="selectCategory('{{ $category->slug }}')" style="cursor: pointer; transition: all 0.3s ease;">
                <div class="mb-3">
                    <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="img-fluid" style="height: 80px; object-fit: contain;">
                </div>
                <h4 class="fw-bold text-dark mb-2">{{ $category->name }}</h4>
                <p class="text-muted small mb-3">Professional device selling service</p>
                <button class="btn btn-dark w-100 rounded-3">Select</button>
            </div>
        </div>
        @endforeach
    </div>

    <div class="text-center mt-5">
        <p class="text-muted">Secure • Fast • Best Value</p>
    </div>
</div>

<script>
function selectCategory(categorySlug) {
    window.location.href = "{{ route('sell.category', ['category' => ':category']) }}".replace(':category', categorySlug);
}
</script>

<style>
.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    border-color: #28a745;
}

.category-card {
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.category-card:hover .btn {
    background-color: #28a745;
    border-color: #28a745;
}
</style>
@endsection

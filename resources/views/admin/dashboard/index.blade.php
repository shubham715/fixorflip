@extends('layouts.adminapp')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold mb-0">
                <i class="bx bx-home-smile me-2"></i>Dashboard
            </h4>
            <p class="text-muted mb-0">Welcome back, {{ auth()->user()->name }}</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <!-- Brands -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="icon-base bx bx-shopping-bag"></i>
                            </span>
                        </div>
                        <div class="card-info">
                            <h5 class="card-title mb-0">{{ $totalBrands }}</h5>
                            <small class="text-muted">Total Brands</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Brands -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="icon-base bx bx-check-circle"></i>
                            </span>
                        </div>
                        <div class="card-info">
                            <h5 class="card-title mb-0">{{ $activeBrands }}</h5>
                            <small class="text-muted">Active Brands</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Brand Models -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-info">
                                <i class="icon-base bx bx-mobile-alt"></i>
                            </span>
                        </div>
                        <div class="card-info">
                            <h5 class="card-title mb-0">{{ $totalBrandModels }}</h5>
                            <small class="text-muted">Total Models</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-warning">
                                <i class="icon-base bx bx-category"></i>
                            </span>
                        </div>
                        <div class="card-info">
                            <h5 class="card-title mb-0">{{ $totalCategories }}</h5>
                            <small class="text-muted">Categories</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Variations -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-danger">
                                <i class="icon-base bx bx-cog"></i>
                            </span>
                        </div>
                        <div class="card-info">
                            <h5 class="card-title mb-0">{{ $totalVariations }}</h5>
                            <small class="text-muted">Variations</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Device Conditions -->
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-dark">
                                <i class="icon-base bx bx-slider"></i>
                            </span>
                        </div>
                        <div class="card-info">
                            <h5 class="card-title mb-0">{{ $totalDeviceConditions }}</h5>
                            <small class="text-muted">Device Conditions</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Brand Models -->
    @if($recentModels->count() > 0)
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Recent Brand Models</h5>
                    <a href="{{ route('admin.brands.index') }}" class="btn btn-primary btn-sm">
                        <i class="bx bx-right-arrow-alt"></i> View All Brands
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Model</th>
                                    <th>Brand</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentModels as $model)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($model->image)
                                                <img src="{{ asset('storage/'.$model->image) }}" alt="{{ $model->name }}" 
                                                     class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <strong>{{ $model->name }}</strong>
                                                @if($model->subtitle)
                                                    <br><small class="text-muted">{{ $model->subtitle }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $model->brand->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $model->brand->category->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $model->status ? 'success' : 'danger' }}">
                                            {{ $model->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>{{ $model->created_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('admin.brands.show', $model->brand_id) }}" class="btn btn-sm btn-primary">
                                            <i class="bx bx-show"></i> View Brand
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-zap me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-primary w-100">
                                <i class="bx bx-shopping-bag d-block mb-2" style="font-size: 24px;"></i>
                                Manage Brands
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.variations.index') }}" class="btn btn-outline-info w-100">
                                <i class="bx bx-cog d-block mb-2" style="font-size: 24px;"></i>
                                Manage Variations
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.device-conditions.index') }}" class="btn btn-outline-warning w-100">
                                <i class="bx bx-slider d-block mb-2" style="font-size: 24px;"></i>
                                Device Conditions
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.profile.edit') }}" class="btn btn-outline-secondary w-100">
                                <i class="bx bx-user d-block mb-2" style="font-size: 24px;"></i>
                                Profile Settings
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
.table.table-striped thead th {
    background: #322372;
    color: #fff;
}
@media (max-width: 768px) {
    .container-xxl.flex-grow-1.container-p-y {
        padding: 10px;
    }
    
    .card-header.d-flex.align-items-center.justify-content-between {
        padding: 15px;
    }
    .card-body {
        padding: 15px;
    }
    
    .table.table-striped th,.table.table-striped td {
        padding: 10px;
    }
}
</style>
@endsection
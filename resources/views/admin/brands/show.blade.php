@extends('layouts.adminapp')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.brands.index') }}">Sell / Brands</a>
                            </li>
                            <li class="breadcrumb-item active">{{ $brand->name }}</li>
                        </ol>
                    </nav>
                    <h4 class="fw-bold mb-0">
                        Brand Details: {{ $brand->name }}
                    </h4>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back me-2"></i>Back to Brands
                    </a>
                    <a href="{{ route('admin.brands.models.create', $brand->id) }}" class="btn btn-success">
                        <i class="bx bx-plus me-2"></i>Add New Model
                    </a>
                    <button type="button" class="btn btn-primary" onclick="editBrand({{ $brand->id }})">
                        <i class="bx bx-edit me-2"></i>Edit
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Brand Information -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">Brand Information</h5>
                <div class="card-body">
                    <div class="row">
                        <!-- Brand Image -->
                        <div class="col-md-3">
                            <div class="text-center">
                                @if($brand->image)
                                    <img src="{{ asset('storage/'.$brand->image) }}" alt="{{ $brand->name }}" class="img-fluid rounded" style="max-width: 100%; height: 200px; object-fit: cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light rounded" style="height: 200px;">
                                        <div class="text-muted">
                                            <i class="bx bx-image-alt bx-3x"></i>
                                            <p class="mb-0">No Image</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Brand Details -->
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Brand Name</label>
                                        <p class="text-muted">{{ $brand->name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Category</label>
                                        <p class="text-muted">{{ $brand->category->name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Status</label>
                                        <p class="mb-0">
                                            @if($brand->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Slug</label>
                                        <p class="text-muted">{{ $brand->slug }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Created At</label>
                                        <p class="text-muted">{{ $brand->created_at->format('d M Y, h:i A') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Updated At</label>
                                        <p class="text-muted">{{ $brand->updated_at->format('d M Y, h:i A') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Models -->
    @if($brand->brandModels->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Brand Models ({{ $brand->brandModels->count() }})</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($brand->brandModels as $model)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card border h-100">
                                @if($model->image)
                                    <img src="{{ asset('storage/'.$model->image) }}" class="card-img-top" alt="{{ $model->name }}" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light" style="height: 200px;">
                                        <div class="text-muted text-center">
                                            <i class="bx bx-image-alt" style="font-size: 48px;"></i>
                                            <p class="mb-0">No Image</p>
                                        </div>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title">{{ $model->name }}</h5>
                                    @if($model->subtitle)
                                        <p class="text-muted small mb-2">{{ $model->subtitle }}</p>
                                    @endif
                                    
                                    @php
                                        $prices = $model->brandModelPrices;
                                        $minPrice = $prices->min('price');
                                        $maxPrice = $prices->max('price');
                                        
                                        // Get unique variations
                                        $variations = collect();
                                        for($i = 1; $i <= 7; $i++) {
                                            $varIds = $prices->pluck("variation_id_$i")->filter()->unique();
                                            if($varIds->isNotEmpty()) {
                                                $vars = \App\Models\Variation::whereIn('id', $varIds)->get();
                                                $variations = $variations->merge($vars);
                                            }
                                        }
                                        $variations = $variations->unique('id');
                                    @endphp
                                    
                                    @if($variations->count() > 0)
                                        <div class="mb-2">
                                            <strong class="text-primary">Variations:</strong>
                                            <div class="mt-1">
                                                @foreach($variations as $variation)
                                                    <span class="badge bg-info me-1">{{ $variation->title }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                    
                                    @if($minPrice && $maxPrice)
                                        <div class="mb-2">
                                            <strong class="text-success">Price Range:</strong>
                                            <span class="text-muted">
                                                ₹{{ number_format($minPrice, 2) }}
                                                @if($minPrice != $maxPrice)
                                                    - ₹{{ number_format($maxPrice, 2) }}
                                                @endif
                                            </span>
                                        </div>
                                    @endif
                                    
                                    <div class="mb-2">
                                        <strong>Price Configurations:</strong>
                                        <span class="badge bg-secondary">{{ $prices->count() }}</span>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="badge bg-{{ $model->status ? 'success' : 'danger' }}">
                                            {{ $model->status ? 'Active' : 'Inactive' }}
                                        </span>
                                        <small class="text-muted">{{ $model->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a href="{{ route('admin.brands.models.edit', [$brand->id, $model->id]) }}" class="btn btn-sm btn-primary flex-fill">
                                            <i class="bx bx-edit"></i> Edit
                                        </a>
                                        <a href="{{ route('admin.brands.models.duplicate', [$brand->id, $model->id]) }}" class="btn btn-sm btn-info flex-fill">
                                            <i class="bx bx-copy"></i> Duplicate
                                        </a>
                                        <button onclick="deleteModel({{ $brand->id }}, {{ $model->id }})" class="btn btn-sm btn-danger flex-fill">
                                            <i class="bx bx-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bx bx-package" style="font-size: 64px; color: #ddd;"></i>
                    <h5 class="mt-3">No Models Yet</h5>
                    <p class="text-muted">Start by adding your first model for this brand</p>
                    <a href="{{ route('admin.brands.models.create', $brand->id) }}" class="btn btn-primary">
                        <i class="bx bx-plus me-2"></i>Add First Model
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Statistics -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $brand->brandModels->count() }}</h4>
                            <p class="card-text">Total Models</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bx bx-mobile-alt bx-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $brand->brandModels->where('status', true)->count() }}</h4>
                            <p class="card-text">Active Models</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bx bx-check-circle bx-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $brand->brandModels->where('status', false)->count() }}</h4>
                            <p class="card-text">Inactive Models</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bx bx-x-circle bx-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title">{{ $brand->category->name ?? 'N/A' }}</h4>
                            <p class="card-text">Category</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bx bx-category bx-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editBrand(brandId) {
    window.location.href = "{{ route('admin.brands.edit', ':id') }}".replace(':id', brandId);
}

function deleteBrand(brandId) {
    if (confirm('Are you sure you want to delete this brand?')) {
        $.ajax({
            url: "{{ route('admin.brands.destroy', ':id') }}".replace(':id', brandId),
            type: 'DELETE',
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('admin.brands.index') }}";
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function(xhr) {
                showToast('Error deleting brand', 'error');
            }
        });
    }
}

function deleteModel(brandId, modelId) {
    if (confirm('Are you sure you want to delete this model? This action cannot be undone.')) {
        $.ajax({
            url: `/admin/brands/${brandId}/models/${modelId}`,
            type: 'DELETE',
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.success) {
                    showToast(response.message, 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function(xhr) {
                showToast('Error deleting model', 'error');
            }
        });
    }
}

function showToast(message, type = 'info') {
    // Simple toast notification
    const toastClass = type === 'success' ? 'bg-success' : type === 'error' ? 'bg-danger' : 'bg-info';
    const toast = $(`
        <div class="toast align-items-center text-white ${toastClass} border-0 position-fixed" style="top: 20px; right: 20px; z-index: 9999;">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `);
    
    $('body').append(toast);
    const bsToast = new bootstrap.Toast(toast[0]);
    bsToast.show();
    
    toast.on('hidden.bs.toast', function() {
        $(this).remove();
    });
}
</script>
@endpush
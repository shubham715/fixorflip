@extends('layouts.adminapp')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="fw-bold mb-0">
                    @if(isset($selectedCategory) && $selectedCategory)
                        <span class="text-muted fw-light">Sell /</span> {{ $selectedCategory->name }} Brands
                    @else
                        <span class="text-muted fw-light">Sell /</span> Brands
                    @endif
                </h4>
                <button type="button" class="btn btn-primary" onclick="openAddBrandModal()">
                    <i class="bx bx-plus me-2"></i>Add New
                </button>
            </div>
        </div>
    </div>

    <!-- Brands Table -->
    <div class="card">
        <h5 class="card-header">
            @if(isset($selectedCategory) && $selectedCategory)
                {{ $selectedCategory->name }} Brands
            @else
                All Brands
            @endif
        </h5>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="brands-table" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Brand Name</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Brand Add/Edit Modal -->
<div class="modal fade" id="brandModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="brandModalTitle">Add New Brand</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="brandForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="brandId" name="brandId">
                    
                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="brandName" class="form-label">Brand Name *</label>
                            <input type="text" class="form-control" id="brandName" name="name" required>
                            <div class="invalid-feedback" id="brandNameError"></div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="brandCategory" class="form-label">Category *</label>
                            <select class="form-select" id="brandCategory" name="category_id" required>
                                <option value="">Select Category</option>
                            </select>
                            <div class="invalid-feedback" id="brandCategoryError"></div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="brandImage" class="form-label">Image</label>
                            <input type="file" class="form-control" id="brandImage" name="image" accept="image/*">
                            <div class="form-text">Max file size: 2MB. Allowed formats: jpeg, png, jpg, gif, svg</div>
                            <div class="invalid-feedback" id="brandImageError"></div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="brandStatus" name="status" checked>
                                <label class="form-check-label" for="brandStatus">
                                    Active
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3" id="imagePreviewContainer" style="display: none;">
                        <div class="col-12">
                            <label class="form-label">Current Image</label>
                            <div>
                                <img id="currentImagePreview" src="" alt="Current Image" class="img-thumbnail" style="max-width: 200px;">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="saveBrand()">
                    <span id="saveBtnText">Save</span>
                    <span id="saveBtnSpinner" class="spinner-border spinner-border-sm ms-2" style="display: none;"></span>
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Pre-loaded categories data from server
window.categoriesData = @json($categories ?? []);
window.selectedCategoryId = @json($selectedCategory ? $selectedCategory->id : null);

$(document).ready(function() {
    // Get category from window data or URL parameter
    const urlParams = new URLSearchParams(window.location.search);
    const categoryId = urlParams.get('category') || window.selectedCategoryId;
    
    // Initialize DataTable
    const brandsTable = $('#brands-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.brands.getBrands') }}",
            data: function(d) {
                d._token = "{{ csrf_token() }}";
                d.category_id = categoryId;
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'image', name: 'image', orderable: false },
            { data: 'name', name: 'name' },
            { data: 'category', name: 'category_id' },
            { data: 'status', name: 'status', orderable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[0, 'desc']],
        pageLength: 25,
        responsive: true
    });

    // CSRF token setup for AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Image preview when file is selected
    $('#brandImage').change(function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#currentImagePreview').attr('src', e.target.result);
                $('#imagePreviewContainer').show();
            };
            reader.readAsDataURL(file);
        }
    });
});

function openAddBrandModal() {
    // Reset form
    $('#brandForm')[0].reset();
    $('#brandId').val('');
    $('#brandModalTitle').text('Add New Brand');
    $('#saveBtnText').text('Save');
    $('#imagePreviewContainer').hide();
    
    // Clear validation errors
    $('.invalid-feedback').text('').hide();
    $('.form-control, .form-select').removeClass('is-invalid');
    
    // Populate categories from pre-loaded data
    populateCategoriesDropdown(window.categoriesData);
    
    // If there's a selected category, pre-select it
    if (window.selectedCategoryId) {
        $('#brandCategory').val(window.selectedCategoryId);
    }
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('brandModal'));
    modal.show();
}

function editBrand(brandId) {
    // Reset form
    $('#brandForm')[0].reset();
    $('#brandModalTitle').text('Edit Brand');
    $('#saveBtnText').text('Update');
    
    // Clear validation errors
    $('.invalid-feedback').text('').hide();
    $('.form-control, .form-select').removeClass('is-invalid');
    
    // Load brand data
    $.ajax({
        url: "{{ route('admin.brands.edit', ':id') }}".replace(':id', brandId),
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.brand) {
                const brand = response.brand;
                
                $('#brandId').val(brand.id);
                $('#brandName').val(brand.name);
                $('#brandStatus').prop('checked', brand.status == 1);
                
                // Populate categories dropdown with pre-loaded data FIRST
                populateCategoriesDropdown(window.categoriesData);
                
                // THEN set the selected category value after options are loaded
                setTimeout(function() {
                    $('#brandCategory').val(brand.category_id);
                }, 100);
                
                // Show current image if exists
                if (brand.image) {
                    $('#currentImagePreview').attr('src', '/' + brand.image);
                    $('#imagePreviewContainer').show();
                } else {
                    $('#imagePreviewContainer').hide();
                }
                
                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('brandModal'));
                modal.show();
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: 'Brand not found',
                    icon: 'error',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        },
        error: function(xhr) {
            Swal.fire({
                title: 'Error!',
                text: 'Error loading brand data',
                icon: 'error',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
}

function viewBrand(brandId) {
    window.location.href = "{{ route('admin.brands.show', ':id') }}".replace(':id', brandId);
}

function deleteBrand(brandId) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'You won\'t be able to revert this!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('admin.brands.destroy', ':id') }}".replace(':id', brandId),
                type: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.message,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        $('#brands-table').DataTable().ajax.reload();
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Error deleting brand',
                        icon: 'error',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }
    });
}

function saveBrand() {
    const formData = new FormData($('#brandForm')[0]);
    const brandId = $('#brandId').val();
    const isEdit = brandId !== '';
    
    // Show loading state
    $('#saveBtnText').hide();
    $('#saveBtnSpinner').show();
    
    // Determine URL and method using Laravel routes
    const url = isEdit
        ? "{{ route('admin.brands.update', ':id') }}".replace(':id', brandId)
        : "{{ route('admin.brands.store') }}";
    
    formData.append('_method', isEdit ? 'PUT' : 'POST');
    
    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    title: 'Success!',
                    text: response.message,
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
                $('#brandModal').modal('hide');
                $('#brands-table').DataTable().ajax.reload();
            }
        },
        error: function(xhr) {
            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                Object.keys(errors).forEach(function(field) {
                    $(`#${field}Error`).text(errors[field][0]).show();
                    $(`#${field === 'name' ? 'brandName' : field === 'category_id' ? 'brandCategory' : 'brandImage'}`).addClass('is-invalid');
                });
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: 'Error saving brand',
                    icon: 'error',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        },
        complete: function() {
            // Hide loading state
            $('#saveBtnText').show();
            $('#saveBtnSpinner').hide();
        }
    });
}

function populateCategoriesDropdown(categories) {
    const $categorySelect = $('#brandCategory');
    $categorySelect.empty().append('<option value="">Select Category</option>');
    
    categories.forEach(function(category) {
        $categorySelect.append(`<option value="${category.id}">${category.name}</option>`);
    });
}
</script>
@endpush

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
@endpush

@push('scripts')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
@endpush
@extends('layouts.adminapp')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold mb-0">
                        <i class="bx bx-mobile-alt me-2"></i>Device Conditions
                        @if($selectedCategory)
                            <span class="text-muted">/ {{ $selectedCategory->name }}</span>
                        @endif
                    </h4>
                    <p class="text-muted mb-0">Manage device condition types for different categories</p>
                </div>
                <div>
                    <button type="button" class="btn btn-primary" onclick="addCondition()">
                        <i class="bx bx-plus me-2"></i>Add New Condition
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Filter -->
    <div class="row mb-4">
        <div class="col-md-4">
            <select class="form-select" id="categoryFilter" onchange="filterByCategory(this.value)">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $selectedCategory && $selectedCategory->id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- DataTable Card -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="conditionsTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Short Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="conditionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Device Condition</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="conditionForm">
                @csrf
                <input type="hidden" id="conditionId" name="id">
                <input type="hidden" id="formMethod" name="_method" value="POST">
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Please select a category.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            <div class="invalid-feedback">Please provide a condition name.</div>
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label for="short_description" class="form-label">Short Description</label>
                            <input type="text" class="form-control" id="short_description" name="short_description"
                                   placeholder="Brief description (shown in listings)">
                        </div>
                        
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="5"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">
                        <i class="bx bx-save me-2"></i>Save Condition
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<!-- Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
@endpush

@push('scripts')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<!-- Summernote JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>

<script>
let table;
let conditionModal;

$(document).ready(function() {
    // Initialize modal
    conditionModal = new bootstrap.Modal(document.getElementById('conditionModal'));
    
    // Initialize Summernote
    $('#description').summernote({
        height: 200,
        toolbar: [
            ['style', ['style', 'bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ]
    });
    
    // Initialize DataTable
    table = $('#conditionsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.device-conditions.getDeviceConditions') }}",
            data: function(d) {
                d.category_id = $('#categoryFilter').val();
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'category', name: 'category' },
            { data: 'name', name: 'name' },
            { data: 'short_description', name: 'short_description', orderable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[0, 'desc']]
    });
});

// Filter by category
function filterByCategory(categoryId) {
    if (categoryId) {
        window.location.href = "{{ url('admin/device-conditions/category') }}/" + categoryId;
    } else {
        window.location.href = "{{ route('admin.device-conditions.index') }}";
    }
}

// Add new condition
function addCondition() {
    $('#modalTitle').text('Add Device Condition');
    $('#conditionForm')[0].reset();
    $('#conditionId').val('');
    $('#formMethod').val('POST');
    $('#description').summernote('code', '');
    $('#conditionForm').removeClass('was-validated');
    conditionModal.show();
}

// Edit condition
function editCondition(id) {
    $.ajax({
        url: "{{ url('admin/device-conditions') }}/" + id + "/edit",
        type: 'GET',
        success: function(response) {
            $('#modalTitle').text('Edit Device Condition');
            $('#conditionId').val(response.condition.id);
            $('#formMethod').val('PUT');
            $('#category_id').val(response.condition.category_id);
            $('#name').val(response.condition.name);
            $('#short_description').val(response.condition.short_description || '');
            $('#description').summernote('code', response.condition.description || '');
            $('#conditionForm').removeClass('was-validated');
            conditionModal.show();
        },
        error: function(xhr) {
            showToast('Error loading condition data', 'error');
        }
    });
}

// Delete condition
function deleteCondition(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ url('admin/device-conditions') }}/" + id,
                type: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        showToast(response.message, 'success');
                        table.ajax.reload();
                    }
                },
                error: function(xhr) {
                    showToast('Error deleting condition', 'error');
                }
            });
        }
    });
}

// Handle form submission
$('#conditionForm').on('submit', function(e) {
    e.preventDefault();
    
    // Validate form
    if (!this.checkValidity()) {
        e.stopPropagation();
        $(this).addClass('was-validated');
        return;
    }
    
    const id = $('#conditionId').val();
    const method = $('#formMethod').val();
    const url = id 
        ? "{{ url('admin/device-conditions') }}/" + id 
        : "{{ route('admin.device-conditions.store') }}";
    
    const saveBtn = $('#saveBtn');
    saveBtn.prop('disabled', true);
    saveBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...');
    
    const formData = new FormData(this);
    formData.append('_method', method);
    
    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                showToast(response.message, 'success');
                conditionModal.hide();
                table.ajax.reload();
                $('#conditionForm')[0].reset();
                $('#description').summernote('code', '');
            } else {
                showToast(response.message || 'Error saving condition', 'error');
            }
            saveBtn.prop('disabled', false);
            saveBtn.html('<i class="bx bx-save me-2"></i>Save Condition');
        },
        error: function(xhr) {
            let message = 'Error saving condition';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                message = Object.values(xhr.responseJSON.errors).flat().join(', ');
            }
            showToast(message, 'error');
            saveBtn.prop('disabled', false);
            saveBtn.html('<i class="bx bx-save me-2"></i>Save Condition');
        }
    });
});

// Toast notification function
function showToast(message, type = 'info') {
    const bgClass = type === 'success' ? 'bg-success' : type === 'error' ? 'bg-danger' : 'bg-info';
    const toast = $(`
        <div class="toast align-items-center text-white ${bgClass} border-0 position-fixed" 
             style="top: 20px; right: 20px; z-index: 9999;">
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
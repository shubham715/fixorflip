@extends('layouts.adminapp')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="fw-bold mb-0">
                    @if(isset($selectedCategory) && $selectedCategory)
                        <span class="text-muted fw-light">Variations /</span> {{ $selectedCategory->name }} Variations
                    @else
                        <span class="text-muted fw-light">Variations /</span> All Variations
                    @endif
                </h4>
                <a href="{{ route('admin.variations.create', ['category' => $selectedCategory ? $selectedCategory->id : '']) }}" class="btn btn-primary">
                    <i class="bx bx-plus me-2"></i>Add New
                </a>
            </div>
        </div>
    </div>

    <!-- Variations Table -->
    <div class="card">
        <h5 class="card-header">
            @if(isset($selectedCategory) && $selectedCategory)
                {{ $selectedCategory->name }} Variations
            @else
                All Variations
            @endif
        </h5>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="variations-table" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Subtitle</th>
                            <th>Help Title</th>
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
    const variationsTable = $('#variations-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.variations.getVariations') }}",
            data: function(d) {
                d._token = "{{ csrf_token() }}";
                d.category_id = categoryId;
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'title', name: 'title' },
            { data: 'subtitle', name: 'subtitle' },
            { data: 'help_title', name: 'help_title' },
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
});

function editVariation(variationId) {
    window.location.href = "{{ route('admin.variations.edit', ':id') }}".replace(':id', variationId);
}

function deleteVariation(variationId) {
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
                url: "{{ route('admin.variations.destroy', ':id') }}".replace(':id', variationId),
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
                        $('#variations-table').DataTable().ajax.reload();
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
                        text: 'Error deleting variation',
                        icon: 'error',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }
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
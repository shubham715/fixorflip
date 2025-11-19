@extends('layouts.adminapp')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold mb-0">
                <span class="text-muted fw-light">Variations /</span> Edit Variation
            </h4>
        </div>
    </div>

    <form id="variationForm">
        @csrf
        <input type="hidden" name="_method" value="PUT">
        <input type="hidden" id="variation_id" value="{{ $variation->id }}">
        
        <!-- Section 1: Variation Details -->
        <div class="card mb-4">
            <h5 class="card-header">Section 1: Variation Details</h5>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="category_id" class="form-label">Category *</label>
                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $variation->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $variation->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="subtitle" class="form-label">Subtitle</label>
                        <input type="text" class="form-control @error('subtitle') is-invalid @enderror" id="subtitle" name="subtitle" value="{{ old('subtitle', $variation->subtitle) }}">
                        @error('subtitle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="help_title" class="form-label">Help Title</label>
                        <input type="text" class="form-control @error('help_title') is-invalid @enderror" id="help_title" name="help_title" value="{{ old('help_title', $variation->help_title) }}">
                        @error('help_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="help_detail_small" class="form-label">Help Detail Small</label>
                        <textarea class="form-control @error('help_detail_small') is-invalid @enderror" id="help_detail_small" name="help_detail_small" rows="3">{{ old('help_detail_small', $variation->help_detail_small) }}</textarea>
                        @error('help_detail_small')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="help_detail_large" class="form-label">Help Detail Large</label>
                        <textarea class="form-control @error('help_detail_large') is-invalid @enderror" id="help_detail_large" name="help_detail_large" rows="5">{{ old('help_detail_large', $variation->help_detail_large) }}</textarea>
                        @error('help_detail_large')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="status" name="status" {{ old('status', $variation->status) ? 'checked' : '' }}>
                            <label class="form-check-label" for="status">
                                Active
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Variation Options -->
        <div class="card mb-4">
            <h5 class="card-header d-flex justify-content-between align-items-center">
                <span>Section 2: Variation Options</span>
                <button type="button" class="btn btn-sm btn-primary" onclick="addOptionRow()">
                    <i class="bx bx-plus"></i> Add More
                </button>
            </h5>
            <div class="card-body">
                <div id="optionsContainer">
                    @if(old('options'))
                        @foreach(old('options') as $index => $option)
                            <div class="option-row mb-3" data-index="{{ $index }}">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <label class="form-label">Name *</label>
                                                <input type="text" class="form-control @error('options.'.$index.'.name') is-invalid @enderror" name="options[{{ $index }}][name]" value="{{ $option['name'] }}" required>
                                                @error('options.'.$index.'.name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Details</label>
                                                <input type="text" class="form-control @error('options.'.$index.'.details') is-invalid @enderror" name="options[{{ $index }}][details]" value="{{ $option['details'] ?? '' }}">
                                                @error('options.'.$index.'.details')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger btn-sm w-100 delete-option" onclick="deleteOptionRow(this)">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @elseif($variation->variationOptions->count() > 0)
                        @foreach($variation->variationOptions as $index => $option)
                            <div class="option-row mb-3" data-index="{{ $index }}">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <label class="form-label">Name *</label>
                                                <input type="text" class="form-control" name="options[{{ $index }}][name]" value="{{ $option->name }}" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Details</label>
                                                <input type="text" class="form-control" name="options[{{ $index }}][details]" value="{{ $option->details }}">
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger btn-sm w-100 delete-option" onclick="deleteOptionRow(this)">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="option-row mb-3" data-index="0">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label class="form-label">Name *</label>
                                            <input type="text" class="form-control" name="options[0][name]" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Details</label>
                                            <input type="text" class="form-control" name="options[0][details]">
                                        </div>
                                        <div class="col-md-1 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger btn-sm w-100 delete-option" onclick="deleteOptionRow(this)" disabled>
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <small class="text-muted">* At least one variation option is required</small>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.variations.index', ['category' => $variation->category_id]) }}" class="btn btn-secondary">
                        <i class="bx bx-x"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary" id="saveBtn">
                        <span id="saveBtnIcon"><i class="bx bx-save"></i></span>
                        <span id="saveBtnText">Update Variation</span>
                        <span id="saveBtnSpinner" class="spinner-border spinner-border-sm ms-2" style="display: none;"></span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
<!-- Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
@endpush

@push('scripts')
<!-- Summernote JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
let optionIndex = {{ old('options') ? count(old('options')) : ($variation->variationOptions->count() > 0 ? $variation->variationOptions->count() : 1) }};

$(document).ready(function() {
    // Initialize Summernote for help_detail_large
    $('#help_detail_large').summernote({
        height: 200,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ]
    });

    updateDeleteButtons();
});

function addOptionRow() {
    const container = $('#optionsContainer');
    const newRow = `
        <div class="option-row mb-3" data-index="${optionIndex}">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-5">
                            <label class="form-label">Name *</label>
                            <input type="text" class="form-control" name="options[${optionIndex}][name]" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Details</label>
                            <input type="text" class="form-control" name="options[${optionIndex}][details]">
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-danger btn-sm w-100 delete-option" onclick="deleteOptionRow(this)">
                                <i class="bx bx-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    container.append(newRow);
    optionIndex++;
    updateDeleteButtons();
}

function deleteOptionRow(button) {
    $(button).closest('.option-row').remove();
    updateDeleteButtons();
}

function updateDeleteButtons() {
    const rowCount = $('.option-row').length;
    $('.delete-option').prop('disabled', rowCount <= 1);
}

// Form validation and submission
$('#variationForm').on('submit', function(e) {
    e.preventDefault();
    
    // Check if at least one option has a name
    let hasValidOption = false;
    $('input[name^="options"][name$="[name]"]').each(function() {
        if ($(this).val().trim() !== '') {
            hasValidOption = true;
            return false;
        }
    });

    if (!hasValidOption) {
        Swal.fire({
            title: 'Validation Error',
            text: 'At least one variation option with a name is required',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return false;
    }

    // Get summernote content
    const helpDetailLarge = $('#help_detail_large').summernote('code');
    
    // Prepare form data
    const formData = new FormData(this);
    formData.set('help_detail_large', helpDetailLarge);
    
    const variationId = $('#variation_id').val();
    
    // Show loading state
    $('#saveBtnIcon').hide();
    $('#saveBtnText').text('Saving...');
    $('#saveBtnSpinner').show();
    $('#saveBtn').prop('disabled', true);
    
    // Submit via AJAX
    $.ajax({
        url: "{{ route('admin.variations.update', ':id') }}".replace(':id', variationId),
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
                }).then(() => {
                    window.location.href = "{{ route('admin.variations.index') }}?category=" + $('#category_id').val();
                });
            }
        },
        error: function(xhr) {
            // Hide loading state
            $('#saveBtnIcon').show();
            $('#saveBtnText').text('Update Variation');
            $('#saveBtnSpinner').hide();
            $('#saveBtn').prop('disabled', false);
            
            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                let errorMessage = '<ul class="text-start">';
                Object.keys(errors).forEach(function(field) {
                    errorMessage += '<li>' + errors[field][0] + '</li>';
                    // Add is-invalid class to the field
                    $('[name="' + field + '"]').addClass('is-invalid');
                });
                errorMessage += '</ul>';
                
                Swal.fire({
                    title: 'Validation Error',
                    html: errorMessage,
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: 'Error updating variation. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        }
    });
});

// Remove is-invalid class on input change
$('input, select, textarea').on('change keyup', function() {
    $(this).removeClass('is-invalid');
});
</script>
@endpush
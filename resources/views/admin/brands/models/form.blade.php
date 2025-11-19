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
                                <a href="{{ route('admin.brands.index') }}">Brands</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.brands.show', $brand->id) }}">{{ $brand->name }}</a>
                            </li>
                            <li class="breadcrumb-item active">{{ isset($model) ? 'Edit' : 'Add' }} Model</li>
                        </ol>
                    </nav>
                    <h4 class="fw-bold mb-0">
                        {{ isset($duplicateData) ? 'Duplicate' : (isset($model) ? 'Edit' : 'Add New') }} Model - {{ $brand->name }}
                    </h4>
                </div>
                <div>
                    <a href="{{ route('admin.brands.show', $brand->id) }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back me-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <form id="brandModelForm" enctype="multipart/form-data">
        @csrf
        @if(isset($model) && !isset($duplicateData))
            @method('PUT')
        @endif

        <!-- Section 1: Basic Information -->
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <h5 class="card-header bg-primary text-white">Section 1: Basic Information</h5>
                    <div class="card-body pt-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Brand</label>
                                <input type="text" class="form-control" value="{{ $brand->name }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Category</label>
                                <input type="text" class="form-control" value="{{ $brand->category->name }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Title (Model Name) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name"
                                       value="{{ old('name', $duplicateData['name'] ?? $model->name ?? '') }}" required>
                                <div class="invalid-feedback">Please provide a model name.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Subtitle</label>
                                <input type="text" class="form-control" id="subtitle" name="subtitle"
                                       value="{{ old('subtitle', $duplicateData['subtitle'] ?? $model->subtitle ?? '') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Model Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml,image/webp">
                                @if(isset($model) && $model->image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/'.$model->image) }}" alt="Current Image" 
                                             class="img-thumbnail" style="max-height: 100px;">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Variations -->
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <h5 class="card-header bg-info text-white">Section 2: Variations & Options</h5>
                    <div class="card-body pt-4">
                        @if($variations->count() > 0)
                            <div id="variations-container">
                                @foreach($variations as $variation)
                                    @php
                                        $isVariationSelected = false;
                                        $selectedOptionIds = [];
                                        if(isset($editData) || isset($duplicateData)) {
                                            $data = isset($editData) ? $editData : $duplicateData;
                                            $isVariationSelected = in_array($variation->id, $data['selected_variations'] ?? []);
                                            $selectedOptionIds = $data['selected_options'][$variation->id] ?? [];
                                        }
                                    @endphp
                                    <div class="variation-group mb-4 p-3 border rounded">
                                        <div class="form-check mb-3">
                                            <input class="form-check-input variation-checkbox" type="checkbox"
                                                   id="variation_{{ $variation->id }}"
                                                   name="variations[]"
                                                   value="{{ $variation->id }}"
                                                   data-variation-id="{{ $variation->id }}"
                                                   {{ $isVariationSelected ? 'checked' : '' }}>
                                            <label class="form-check-label fw-bold" for="variation_{{ $variation->id }}">
                                                {{ $variation->title }}
                                                @if($variation->subtitle)
                                                    <span class="text-muted">({{ $variation->subtitle }})</span>
                                                @endif
                                            </label>
                                        </div>
                                        
                                        <div class="variation-options ms-4" id="options_{{ $variation->id }}" style="{{ $isVariationSelected ? '' : 'display: none;' }}">
                                            <label class="form-label fw-semibold text-primary">Select Options:</label>
                                            <div class="row">
                                                @foreach($variation->variationOptions as $option)
                                                    <div class="col-md-4 mb-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input variation-option-checkbox"
                                                                   type="checkbox"
                                                                   id="option_{{ $option->id }}"
                                                                   name="variation_options[{{ $variation->id }}][]"
                                                                   value="{{ $option->id }}"
                                                                   data-variation-id="{{ $variation->id }}"
                                                                   data-option-id="{{ $option->id }}"
                                                                   data-option-name="{{ $option->name }}"
                                                                   data-option-details="{{ $option->details }}"
                                                                   {{ in_array($option->id, $selectedOptionIds) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="option_{{ $option->id }}">
                                                                {{ $option->name }}
                                                                @if($option->details)
                                                                    <small class="text-muted d-block">{{ $option->details }}</small>
                                                                @endif
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="bx bx-info-circle me-2"></i>No variations available for this category.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Device Conditions -->
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <h5 class="card-header bg-warning text-dark">Section 3: Device Conditions</h5>
                    <div class="card-body pt-4">
                        @if($deviceConditions->count() > 0)
                            @php
                                $selectedConditionIds = [];
                                if(isset($editData) || isset($duplicateData)) {
                                    $data = isset($editData) ? $editData : $duplicateData;
                                    $selectedConditionIds = $data['selected_conditions'] ?? [];
                                }
                            @endphp
                            <div class="row">
                                @foreach($deviceConditions as $condition)
                                    <div class="col-md-3 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input device-condition-checkbox"
                                                   type="checkbox"
                                                   id="condition_{{ $condition->id }}"
                                                   name="device_conditions[]"
                                                   value="{{ $condition->id }}"
                                                   data-condition-id="{{ $condition->id }}"
                                                   data-condition-name="{{ $condition->name }}"
                                                   {{ in_array($condition->id, $selectedConditionIds) ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="condition_{{ $condition->id }}">
                                                {{ $condition->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="bx bx-info-circle me-2"></i>No device conditions available.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 4: Pricing Matrix -->
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <h5 class="card-header bg-success text-white">Section 4: Pricing Matrix</h5>
                    <div class="card-body pt-4">
                        <div id="pricing-table-container">
                            @if((isset($editData) || isset($duplicateData)) && isset($editData['prices']) || isset($duplicateData['prices']))
                                @php
                                    $data = isset($editData) ? $editData : $duplicateData;
                                    $pricesData = $data['prices'] ?? [];
                                    
                                    // Group prices to build the matrix
                                    if(count($pricesData) > 0) {
                                        echo '<div class="table-responsive">
                                            <table class="table table-bordered table-sm table-hover">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="min-width: 50px;">#</th>';
                                        
                                        // Add variation headers
                                        $variationHeaders = [];
                                        foreach($data['selected_variations'] as $varId) {
                                            $var = $variations->find($varId);
                                            if($var) {
                                                $variationHeaders[] = $var->title;
                                                echo '<th style="min-width: 120px;">' . $var->title . '</th>';
                                            }
                                        }
                                        
                                        echo '<th style="min-width: 120px;">Condition</th>
                                                        <th style="min-width: 150px;">Price (₹)</th>
                                                        <th style="min-width: 200px;">Note</th>
                                                    </tr>
                                                </thead>
                                                <tbody>';
                                        
                                        // Display each price row
                                        foreach($pricesData as $index => $price) {
                                            echo '<tr class="price-row">
                                                <td>' . ($index + 1) . '</td>';
                                            
                                            // Display variation options
                                            for($i = 1; $i <= 7; $i++) {
                                                if(isset($price['variation_option_id_' . $i]) && $price['variation_option_id_' . $i]) {
                                                    $optId = $price['variation_option_id_' . $i];
                                                    $varId = $price['variation_id_' . $i];
                                                    $option = \App\Models\VariationOption::find($optId);
                                                    if($option) {
                                                        echo '<td>' . $option->name;
                                                        echo '<input type="hidden" name="prices[' . $index . '][variation_id_' . $i . ']" value="' . $varId . '">';
                                                        echo '<input type="hidden" name="prices[' . $index . '][variation_option_id_' . $i . ']" value="' . $optId . '">';
                                                        echo '</td>';
                                                    }
                                                }
                                            }
                                            
                                            // Display condition
                                            if(isset($price['device_condition_id'])) {
                                                $condition = $deviceConditions->find($price['device_condition_id']);
                                                if($condition) {
                                                    echo '<td>' . $condition->name;
                                                    echo '<input type="hidden" name="prices[' . $index . '][device_condition_id]" value="' . $price['device_condition_id'] . '">';
                                                    echo '</td>';
                                                }
                                            }
                                            
                                            // Price input
                                            echo '<td><input type="number" class="form-control form-control-sm price-input"
                                                           name="prices[' . $index . '][price]"
                                                           value="' . ($price['price'] ?? '') . '"
                                                           placeholder="0.00"
                                                           step="0.01"
                                                           min="0"></td>';
                                            
                                            // Note input
                                            echo '<td><input type="text" class="form-control form-control-sm note-input"
                                                           name="prices[' . $index . '][note]"
                                                           value="' . ($price['note'] ?? '') . '"
                                                           placeholder="Optional note"></td>';
                                            
                                            echo '</tr>';
                                        }
                                        
                                        echo '</tbody>
                                            </table>
                                        </div>
                                        <div class="alert alert-success mt-3">
                                            <i class="bx bx-check-circle me-2"></i>
                                            <strong>' . count($pricesData) . '</strong> pricing combinations loaded.
                                        </div>';
                                    }
                                @endphp
                            @else
                                <div class="alert alert-info">
                                    <i class="bx bx-info-circle me-2"></i>
                                    Select variations and device conditions above to generate the pricing table.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="bx bx-save me-2"></i>{{ (isset($model) && !isset($duplicateData)) ? 'Update' : 'Save' }} Model
                        </button>
                        <a href="{{ route('admin.brands.show', $brand->id) }}" class="btn btn-outline-secondary">
                            <i class="bx bx-x me-2"></i>Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let selectedVariations = {};
    let selectedVariationsOrder = [];
    let selectedConditions = [];
    
    // Initialize selected variations on page load for edit/duplicate
    @if(isset($editData) || isset($duplicateData))
        updateSelectedVariations();
        updateSelectedConditions();
    @endif

    // Handle variation checkbox change
    $('.variation-checkbox').on('change', function() {
        const variationId = $(this).data('variation-id');
        const isChecked = $(this).is(':checked');
        
        if (isChecked) {
            $(`#options_${variationId}`).slideDown();
        } else {
            $(`#options_${variationId}`).slideUp();
            // Uncheck all options for this variation
            $(`#options_${variationId} .variation-option-checkbox`).prop('checked', false);
            delete selectedVariations[variationId];
        }
        
        updatePricingTable();
    });

    // Handle variation option checkbox change
    $('.variation-option-checkbox').on('change', function() {
        updateSelectedVariations();
        updatePricingTable();
    });

    // Handle device condition checkbox change
    $('.device-condition-checkbox').on('change', function() {
        updateSelectedConditions();
        updatePricingTable();
    });

    // Update selected variations
    function updateSelectedVariations() {
        selectedVariations = {};
        selectedVariationsOrder = [];
        
        $('.variation-checkbox:checked').each(function() {
            const variationId = $(this).data('variation-id');
            selectedVariationsOrder.push(variationId);
            selectedVariations[variationId] = [];
            
            $(`.variation-option-checkbox[data-variation-id="${variationId}"]:checked`).each(function() {
                selectedVariations[variationId].push({
                    variationId: variationId,
                    optionId: $(this).data('option-id'),
                    name: $(this).data('option-name'),
                    details: $(this).data('option-details')
                });
            });
        });
    }

    // Update selected conditions
    function updateSelectedConditions() {
        selectedConditions = [];
        
        $('.device-condition-checkbox:checked').each(function() {
            selectedConditions.push({
                id: $(this).data('condition-id'),
                name: $(this).data('condition-name')
            });
        });
    }

    // Generate all combinations
    function generateCombinations(arrays) {
        if (arrays.length === 0) return [[]];
        
        const [first, ...rest] = arrays;
        const restCombinations = generateCombinations(rest);
        const combinations = [];
        
        for (const item of first) {
            for (const combination of restCombinations) {
                combinations.push([item, ...combination]);
            }
        }
        
        return combinations;
    }

    // Update pricing table
    function updatePricingTable() {
        const container = $('#pricing-table-container');
        
        // Check if we have both variations and conditions selected
        const variationArrays = Object.values(selectedVariations).filter(arr => arr.length > 0);
        
        if (variationArrays.length === 0 || selectedConditions.length === 0) {
            container.html(`
                <div class="alert alert-info">
                    <i class="bx bx-info-circle me-2"></i>
                    Select variations and device conditions above to generate the pricing table.
                </div>
            `);
            return;
        }

        // Generate all combinations
        const variationCombinations = generateCombinations(variationArrays);
        
        // Build the table with master row
        let tableHtml = `
            <div class="table-responsive">
                <table class="table table-bordered table-sm table-hover">
                    <thead class="table-light">
                        <tr>
                            <th style="min-width: 50px;">#</th>
        `;
        
        // Add variation headers
        selectedVariationsOrder.forEach((variationId) => {
            const variationName = $(`.variation-checkbox[data-variation-id="${variationId}"]`).parent().find('label').text().split('(')[0].trim();
            tableHtml += `<th style="min-width: 120px;">${variationName}</th>`;
        });
        
        tableHtml += `
                            <th style="min-width: 120px;">Condition</th>
                            <th style="min-width: 150px;">Price (₹)</th>
                            <th style="min-width: 200px;">Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-info">
                            <td colspan="${selectedVariationsOrder.length + 2}" class="text-center fw-bold">
                                Master Price/Note (Type here to update all rows below)
                            </td>
                            <td>
                                <input type="number" class="form-control form-control-sm"
                                       id="masterPrice"
                                       placeholder="Enter price for all"
                                       step="0.01"
                                       min="0">
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                       id="masterNote"
                                       placeholder="Enter note for all">
                            </td>
                        </tr>
        `;
        
        let rowNumber = 0;
        
        // Generate rows for each combination with each condition
        variationCombinations.forEach(combination => {
            selectedConditions.forEach(condition => {
                tableHtml += `<tr class="price-row">`;
                tableHtml += `<td>${rowNumber + 1}</td>`;
                
                // Add variation option cells with hidden inputs
                combination.forEach((option, idx) => {
                    tableHtml += `<td>
                        ${option.name}
                        <input type="hidden" name="prices[${rowNumber}][variation_id_${idx + 1}]" value="${option.variationId}">
                        <input type="hidden" name="prices[${rowNumber}][variation_option_id_${idx + 1}]" value="${option.optionId}">
                    </td>`;
                });
                
                // Add condition cell
                tableHtml += `<td>
                    ${condition.name}
                    <input type="hidden" name="prices[${rowNumber}][device_condition_id]" value="${condition.id}">
                </td>`;
                
                // Add price input
                tableHtml += `<td>
                    <input type="number" class="form-control form-control-sm price-input"
                           name="prices[${rowNumber}][price]"
                           placeholder="0.00"
                           step="0.01"
                           min="0">
                </td>`;
                
                // Add note input
                tableHtml += `<td>
                    <input type="text" class="form-control form-control-sm note-input"
                           name="prices[${rowNumber}][note]"
                           placeholder="Optional note">
                </td>`;
                
                tableHtml += `</tr>`;
                rowNumber++;
            });
        });
        
        tableHtml += `
                    </tbody>
                </table>
            </div>
            <div class="alert alert-success mt-3">
                <i class="bx bx-check-circle me-2"></i>
                <strong>${rowNumber}</strong> pricing combinations generated.
            </div>
        `;
        
        container.html(tableHtml);
        
        // Bind master price/note change events
        $('#masterPrice').on('input', function() {
            const masterPrice = $(this).val();
            $('.price-input').val(masterPrice);
        });
        
        $('#masterNote').on('input', function() {
            const masterNote = $(this).val();
            $('.note-input').val(masterNote);
        });
    }
    
    // Function to populate prices when duplicating or editing
    function populatePresetPrices(prices) {
        // Create a map of existing prices based on their variation/condition combination
        const priceMap = {};
        
        prices.forEach(price => {
            // Build a key from all variation_option_ids and device_condition_id
            let keyParts = [];
            for(let i = 1; i <= 7; i++) {
                if(price[`variation_option_id_${i}`]) {
                    keyParts.push(price[`variation_option_id_${i}`]);
                }
            }
            if(price.device_condition_id) {
                keyParts.push('cond_' + price.device_condition_id);
            }
            const key = keyParts.join('_');
            priceMap[key] = price;
        });
        
        // Now match with the generated table rows
        $('.price-row').each(function(rowIndex) {
            const row = $(this);
            let keyParts = [];
            
            // Collect all variation option IDs from hidden inputs
            for(let i = 1; i <= 7; i++) {
                const optId = row.find(`input[name="prices[${rowIndex}][variation_option_id_${i}]"]`).val();
                if(optId) {
                    keyParts.push(optId);
                }
            }
            
            // Add condition ID
            const condId = row.find(`input[name="prices[${rowIndex}][device_condition_id]"]`).val();
            if(condId) {
                keyParts.push('cond_' + condId);
            }
            
            const key = keyParts.join('_');
            
            // If we have a saved price for this combination, populate it
            if(priceMap[key]) {
                if(priceMap[key].price) {
                    row.find(`input[name="prices[${rowIndex}][price]"]`).val(priceMap[key].price);
                }
                if(priceMap[key].note) {
                    row.find(`input[name="prices[${rowIndex}][note]"]`).val(priceMap[key].note);
                }
            }
        });
    }

    // Handle form submission
    $('#brandModelForm').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const submitBtn = $('#submitBtn');
        const formData = new FormData(this);
        
        // Validate basic information
        if (!$('#name').val()) {
            showToast('Please provide a model name', 'error');
            $('#name').addClass('is-invalid');
            return;
        }
        
        // Disable submit button
        submitBtn.prop('disabled', true);
        submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...');
        
        // Determine URL and method (duplicate is same as create)
        const url = form.attr('action') ||
                    "{{ (isset($model) && !isset($duplicateData)) ? route('admin.brands.models.update', [$brand->id, $model->id ?? 0]) : route('admin.brands.models.store', $brand->id) }}";
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showToast(response.message, 'success');
                    setTimeout(function() {
                        window.location.href = "{{ url('admin/brands') }}/{{ $brand->id }}";
                    }, 1000);
                } else {
                    showToast(response.message || 'Error saving model', 'error');
                    submitBtn.prop('disabled', false);
                    submitBtn.html('<i class="bx bx-save me-2"></i>{{ (isset($model) && !isset($duplicateData)) ? "Update" : "Save" }} Model');
                }
            },
            error: function(xhr) {
                let message = 'Error saving model';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    message = Object.values(xhr.responseJSON.errors).flat().join(', ');
                }
                showToast(message, 'error');
                submitBtn.prop('disabled', false);
                submitBtn.html('<i class="bx bx-save me-2"></i>{{ (isset($model) && !isset($duplicateData)) ? "Update" : "Save" }} Model');
            }
        });
    });

    // Toast notification function
    function showToast(message, type = 'info') {
        const toastClass = type === 'success' ? 'bg-success' : type === 'error' ? 'bg-danger' : 'bg-info';
        const toast = $(`
            <div class="toast align-items-center text-white ${toastClass} border-0 position-fixed" 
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
});
</script>
@endpush
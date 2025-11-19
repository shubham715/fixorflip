@extends('layouts.frontapp')

@section('title', 'Sell Your ' . $brand->name . ' - Fix or Flip')
@section('meta_description', 'Select your ' . $brand->name . ' model and get instant cash offer.')

@section('content')
<style>
.step-bar {
    height: 4px;
    background-color: #e0e0e0;
    flex: 1;
    border-radius: 2px;
    transition: background-color 0.3s ease;
}

.step-bar.active {
    background-color: #28a745;
}

.search-icon {
    color: #6c757d;
}

.clickable {
    cursor: pointer;
    transition: all 0.3s ease;
}

.clickable:hover {
    background-color: #f8f9fa;
    border-color: #28a745 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.font-md {
    font-size: 1rem;
}

.font-xs {
    font-size: 0.875rem;
}

.max-w {
    max-width: 800px;
    margin: 0 auto;
}

.bg-color {
    background-color: #f8f9fa;
}

.border-clr {
    border: 1px solid #dee2e6;
}

.font-nunito {
    font-family: 'Nunito', sans-serif;
}

.model-image {
    width: 60px;
    height: 60px;
    object-fit: contain;
}

.variation-card {
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.variation-card.selected {
    border-color: #28a745;
    background-color: #f0f9f4;
}

.variation-option {
    border: 1px solid #e0e0e0;
    border-radius: 6px;
    padding: 0.75rem;
    margin: 0.5rem 0;
    cursor: pointer;
    transition: all 0.3s ease;
}

.variation-option:hover {
    border-color: #28a745;
    background-color: #f8f9fa;
}

.variation-option.selected {
    border-color: #28a745;
    background-color: #d4edda;
    font-weight: 600;
}

.loading-spinner {
    display: none;
    text-align: center;
    padding: 2rem;
}

.loading-spinner.active {
    display: block;
}

#step2Container {
    display: none;
}

#step2Container.active {
    display: block;
}

.help-detail-small-box {
    background-color: #e7f3ff;
    border-left: 3px solid #2196F3;
    padding: 0.75rem;
    margin-top: 0.5rem;
    margin-bottom: 0.75rem;
    font-size: 0.875rem;
}

.help-link {
    color: #28a745;
    cursor: pointer;
    font-size: 0.875rem;
    text-decoration: underline;
    white-space: nowrap;
}

.help-link:hover {
    color: #1e7e34;
}

.help-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.help-modal-content {
    background-color: #fefefe;
    margin: 10% auto;
    padding: 2rem;
    border-radius: 8px;
    width: 90%;
    max-width: 600px;
    position: relative;
}

.help-modal-close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    line-height: 20px;
}

.help-modal-close:hover {
    color: #000;
}
</style>

<div class="container pt-4 max-w">
    <!-- Step Header -->
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="small fw-semibold">
            <span id="currentStep">STEP 1</span> / 4
        </div>
        <div class="fw-semibold small" id="stepDescription">Select your item</div>
    </div>

    <!-- Segmented Progress Bar -->
    <div class="d-flex gap-2 mb-4" id="progressBar">
        <div class="step-bar active" data-step="1"></div>
        <div class="step-bar" data-step="2"></div>
        <div class="step-bar" data-step="3"></div>
        <div class="step-bar" data-step="4"></div>
    </div>

    <!-- Step 1: Model Selection -->
    <div id="step1Container">
        <!-- Search Box -->
        <div class="mb-4 position-relative">
            <span class="search-icon position-absolute top-50 start-0 translate-middle-y ms-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" 
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 21l-4.34-4.34"/>
                    <circle cx="11" cy="11" r="8"/>
                </svg>
            </span>
            <input type="text" id="modelSearch" class="form-control ps-5 p-3" placeholder="Search for a model">
        </div>

        <!-- Section Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0 fw-semibold font-md">Choose your model</h5>
            <a href="#" class="text-success font-xs">How do I find this?</a>
        </div>

        <!-- Model Boxes -->
        <div class="d-grid gap-3" id="modelsList">
            @forelse($models as $model)
            <div class="p-3 border rounded shadow-sm d-flex align-items-center clickable model-item" 
                 data-model-id="{{ $model->id }}"
                 data-model-slug="{{ $model->slug }}"
                 data-model-name="{{ $model->name }}">
                @if($model->image)
                    <img src="{{ asset('storage/' . $model->image) }}" class="me-3 model-image" alt="{{ $model->name }}">
                @else
                    <img src="{{ asset('img/default.webp') }}" class="me-3 model-image" alt="{{ $model->name }}">
                @endif
                <span class="font-md">{{ $model->name }}</span>
            </div>
            @empty
            <div class="alert alert-info">
                No models available for {{ $brand->name }} yet.
            </div>
            @endforelse
        </div>

        <!-- Can't find model section -->
        @if($models->count() > 0)
        <div class="border rounded-3 p-4 bg-color text-center mt-4">
            <div class="d-flex justify-content-center align-items-center mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search" aria-hidden="true">
                    <path d="m21 21-4.34-4.34"></path>
                    <circle cx="11" cy="11" r="8"></circle>
                </svg>
                <span class="fw-semibold fs-5 text-dark font-nunito ms-2">Can't find your exact model?</span>
            </div>
            <p class="mb-1">
                <a href="#" class="fw-semibold text-decoration-underline text-dark fs-6 font-nunito">
                    Submit your model request here
                </a>
            </p>
            <p class="text-muted mb-3 fs-6">
                or browse other product categories.
            </p>
            <a href="{{ route('sell.index') }}" class="fw-semibold btn btn-light w-100 py-2 text-center bg-transparent fs-5 text-dark border-clr">
                ← Explore other categories
            </a>
        </div>
        @endif
    </div>

    <!-- Step 2: Variations Selection -->
    <div id="step2Container">
        <div class="loading-spinner" id="loadingSpinner">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading options...</p>
        </div>

        <div id="variationsContent">
            <!-- This will be populated via AJAX -->
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="button" class="btn btn-outline-secondary" id="backToStep1">
                ← Back to Models
            </button>
            <button type="button" class="btn btn-success flex-grow-1" id="continueToStep3">
                Continue to Step 3 →
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const brandSlug = '{{ $brand->slug }}';
    const currentUrl = window.location.pathname;
    const urlParts = currentUrl.split('/').filter(p => p);
    
    let selectedModel = null;
    let selectedVariations = {};

    // Check if we're on step 2 (URL has model slug)
    if (urlParts.length >= 3 && urlParts[0] === 'sell' && urlParts[1] === brandSlug) {
        const modelSlug = urlParts[2];
        // Find the model with this slug
        const modelElement = document.querySelector(`[data-model-slug="${modelSlug}"]`);
        if (modelElement) {
            const modelId = modelElement.dataset.modelId;
            const modelName = modelElement.dataset.modelName;
            loadStep2(modelId, modelName, modelSlug, false);
        }
    }

    // Model search functionality
    const searchInput = document.getElementById('modelSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const modelItems = document.querySelectorAll('.model-item');
            
            modelItems.forEach(item => {
                const modelName = item.dataset.modelName.toLowerCase();
                if (modelName.includes(searchTerm)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }

    // Model selection
    document.querySelectorAll('.model-item').forEach(item => {
        item.addEventListener('click', function() {
            const modelId = this.dataset.modelId;
            const modelName = this.dataset.modelName;
            const modelSlug = this.dataset.modelSlug;
            
            // Update URL without refresh using Laravel route
            const newUrl = `{{ url('sell') }}/${brandSlug}/${modelSlug}`;
            history.pushState({ step: 2, modelId, modelSlug }, '', newUrl);
            
            // Load step 2
            loadStep2(modelId, modelName, modelSlug);
        });
    });

    // Back to step 1
    document.getElementById('backToStep1').addEventListener('click', function() {
        const newUrl = `{{ url('sell') }}/${brandSlug}`;
        history.pushState({ step: 1 }, '', newUrl);
        showStep1();
    });

    // Handle browser back/forward
    window.addEventListener('popstate', function(event) {
        if (event.state) {
            if (event.state.step === 1) {
                showStep1();
            } else if (event.state.step === 2 && event.state.modelId) {
                const modelElement = document.querySelector(`[data-model-id="${event.state.modelId}"]`);
                if (modelElement) {
                    const modelName = modelElement.dataset.modelName;
                    loadStep2(event.state.modelId, modelName, event.state.modelSlug, false);
                }
            }
        }
    });

    function showStep1() {
        document.getElementById('step1Container').style.display = 'block';
        document.getElementById('step2Container').classList.remove('active');
        
        // Update progress bar
        document.querySelectorAll('.step-bar').forEach((bar, index) => {
            if (index === 0) {
                bar.classList.add('active');
            } else {
                bar.classList.remove('active');
            }
        });
        
        // Update step header
        document.getElementById('currentStep').textContent = 'STEP 1';
        document.getElementById('stepDescription').textContent = 'Select your item';
    }

    function loadStep2(modelId, modelName, modelSlug, pushState = true) {
        selectedModel = { id: modelId, name: modelName, slug: modelSlug };
        
        // Hide step 1, show step 2
        document.getElementById('step1Container').style.display = 'none';
        document.getElementById('step2Container').classList.add('active');
        
        // Update progress bar
        document.querySelectorAll('.step-bar').forEach((bar, index) => {
            if (index <= 1) {
                bar.classList.add('active');
            } else {
                bar.classList.remove('active');
            }
        });
        
        // Update step header
        document.getElementById('currentStep').textContent = 'STEP 2';
        document.getElementById('stepDescription').textContent = 'Configure your device';
        
        // Show loading spinner
        document.getElementById('loadingSpinner').classList.add('active');
        document.getElementById('variationsContent').innerHTML = '';
        
        // Fetch variations via AJAX using Laravel route
        const variationsUrl = `{{ url('sell/api/models') }}/${modelId}/variations`;
        fetch(variationsUrl)
            .then(response => response.json())
            .then(data => {
                document.getElementById('loadingSpinner').classList.remove('active');
                
                if (data.success) {
                    renderVariations(data.variations, modelName);
                } else {
                    document.getElementById('variationsContent').innerHTML = `
                        <div class="alert alert-warning">
                            <strong>No variations found</strong><br>
                            This model doesn't have any configuration options yet.
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error loading variations:', error);
                document.getElementById('loadingSpinner').classList.remove('active');
                document.getElementById('variationsContent').innerHTML = `
                    <div class="alert alert-danger">
                        <strong>Error loading options</strong><br>
                        Please try again or contact support.
                    </div>
                `;
            });
    }

    function renderVariations(variations, modelName) {
        let html = `
            <div class="mb-4">
                <h5 class="fw-semibold">Configure your ${modelName}</h5>
                <p class="text-muted">Select the options that match your device</p>
            </div>
        `;

        variations.forEach(variation => {
            html += `
                <div class="variation-card" data-variation-id="${variation.id}">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0">
                                ${variation.title}
                                ${variation.subtitle ? `<span class="text-muted small"> (${variation.subtitle})</span>` : ''}
                            </h6>
                        </div>
                        ${variation.help_title ? `
                            <span class="help-link" onclick="showHelpModal('${escapeHtml(variation.help_title)}', '${escapeHtml(variation.help_detail_large || '')}')">
                                ${variation.help_title}
                            </span>
                        ` : ''}
                    </div>
                    ${variation.help_detail_small ? `
                        <div class="help-detail-small-box">
                            <small>${variation.help_detail_small}</small>
                        </div>
                    ` : ''}
                    <div class="variation-options-container">
            `;

            variation.options.forEach(option => {
                html += `
                    <div class="variation-option" 
                         data-variation-id="${variation.id}"
                         data-option-id="${option.id}"
                         data-option-name="${option.name}">
                        <strong>${option.name}</strong>
                        ${option.details ? `<div class="text-muted small mt-1">${option.details}</div>` : ''}
                    </div>
                `;
            });

            html += `
                    </div>
                </div>
            `;
        });

        document.getElementById('variationsContent').innerHTML = html;

        // Add click handlers for variation options
        document.querySelectorAll('.variation-option').forEach(option => {
            option.addEventListener('click', function() {
                const variationId = this.dataset.variationId;
                const optionId = this.dataset.optionId;
                const optionName = this.dataset.optionName;

                // Remove selection from other options in the same variation
                document.querySelectorAll(`.variation-option[data-variation-id="${variationId}"]`).forEach(opt => {
                    opt.classList.remove('selected');
                });

                // Select this option
                this.classList.add('selected');

                // Store selection
                selectedVariations[variationId] = {
                    optionId: optionId,
                    optionName: optionName
                };

                // Update variation card appearance
                const variationCard = this.closest('.variation-card');
                variationCard.classList.add('selected');
            });
        });
    }

    // Helper function to escape HTML for safe insertion
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML.replace(/'/g, '&#39;');
    }

    // Show help modal
    window.showHelpModal = function(title, content) {
        const modal = document.getElementById('helpModal');
        document.getElementById('helpModalTitle').textContent = title;
        document.getElementById('helpModalContent').innerHTML = content || 'No additional information available.';
        modal.style.display = 'block';
    };

    // Close help modal
    window.closeHelpModal = function() {
        document.getElementById('helpModal').style.display = 'none';
    };

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('helpModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    };

    // Continue to step 3
    document.getElementById('continueToStep3').addEventListener('click', function() {
        // Check if all variations have been selected
        const variationCards = document.querySelectorAll('.variation-card');
        const selectedCount = Object.keys(selectedVariations).length;

        if (selectedCount === 0) {
            alert('Please select at least one option before continuing.');
            return;
        }

        // For now, just log the selections
        console.log('Selected model:', selectedModel);
        console.log('Selected variations:', selectedVariations);
        
        alert('Step 3 will be implemented next. Selected:\n' + 
              'Model: ' + selectedModel.name + '\n' +
              'Options: ' + Object.values(selectedVariations).map(v => v.optionName).join(', '));
    });
});
</script>

<!-- Help Modal -->
<div id="helpModal" class="help-modal">
    <div class="help-modal-content">
        <span class="help-modal-close" onclick="closeHelpModal()">&times;</span>
        <h5 id="helpModalTitle" class="mb-3"></h5>
        <div id="helpModalContent"></div>
    </div>
</div>

@endsection
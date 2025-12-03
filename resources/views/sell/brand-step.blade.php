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
    background: linear-gradient(90deg, #1a5d24 0%, #91be40 100%);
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
    border-color: #1a5d24 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(26, 93, 36, 0.15);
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
    border-color: #1a5d24;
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
    border-color: #1a5d24;
    background-color: #f8f9fa;
}

.variation-option.selected {
    border-color: #1a5d24;
    background: linear-gradient(135deg, #f0f9f4 0%, #e8f5e9 100%);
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

.model-item.hidden {
    display: none !important;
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
    color: #1a5d24;
    cursor: pointer;
    font-size: 0.875rem;
    text-decoration: underline;
    white-space: nowrap;
}

.help-link:hover {
    color: #91be40;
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

.condition-card {
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
}

.condition-card:hover {
    border-color: #1a5d24;
    box-shadow: 0 4px 12px rgba(26, 93, 36, 0.15);
}

.condition-card.selected {
    border-color: #1a5d24;
    background: linear-gradient(135deg, #f0f9f4 0%, #e8f5e9 100%);
    box-shadow: 0 4px 12px rgba(26, 93, 36, 0.25);
}

.condition-radio {
    width: 20px;
    height: 20px;
    min-width: 20px;
    min-height: 20px;
    border: 2px solid #d0d0d0;
    border-radius: 50%;
    display: inline-block;
    position: relative;
    margin-right: 0.75rem;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.condition-card.selected .condition-radio {
    border-color: #1a5d24;
}

.condition-card.selected .condition-radio::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 10px;
    height: 10px;
    background: linear-gradient(135deg, #1a5d24 0%, #91be40 100%);
    border-radius: 50%;
}

.condition-price {
    font-size: 1.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #1a5d24 0%, #91be40 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.condition-description {
    display: none;
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid #e0e0e0;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        max-height: 0;
    }
    to {
        opacity: 1;
        max-height: 500px;
    }
}

#step3Container {
    display: none;
}

#step3Container.active {
    display: block;
}

/* Email Modal */
.email-modal {
    display: none;
    position: fixed;
    z-index: 1050;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.6);
    align-items: center;
    justify-content: center;
}

.email-modal.active {
    display: flex;
}

.email-modal-content {
    background-color: white;
    padding: 2.5rem;
    border-radius: 16px;
    width: 90%;
    max-width: 500px;
    position: relative;
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.email-modal-close {
    position: absolute;
    right: 1.5rem;
    top: 1.5rem;
    font-size: 24px;
    color: #999;
    cursor: pointer;
    background: none;
    border: none;
    line-height: 1;
}

.email-modal-close:hover {
    color: #333;
}

.email-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #1a5d24 0%, #91be40 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
}
</style>

<div class="container pt-5 pb-5 max-w">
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

    <!-- Step 3: Device Condition Selection -->
    <div id="step3Container">
        <div class="loading-spinner" id="loadingSpinnerStep3">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading conditions...</p>
        </div>

        <div id="conditionsContent">
            <!-- This will be populated via AJAX -->
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="button" class="btn btn-outline-secondary" id="backToStep2">
                ← Back to Options
            </button>
            <button type="button" class="btn btn-success flex-grow-1" id="continueToStep4">
                Select this condition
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
    let selectedCondition = null;

    // Check URL parameters for step restoration
    const urlParams = new URLSearchParams(window.location.search);
    const encodedOptions = urlParams.get('opts');
    
    // Check if we're on step 2 or 3 (URL has model slug)
    // URL patterns: /sell/{brand}/{model} or /sell/{brand}/{model}?opts=xxx
    let modelSlugFromUrl = null;
    
    // Handle both /sell/brand/model and /sell/brand/model?opts=xxx patterns
    if (urlParts.length >= 3) {
        // Check for different sell URL patterns
        const sellIndex = urlParts.indexOf('sell');
        if (sellIndex !== -1 && urlParts[sellIndex + 1] === brandSlug && urlParts[sellIndex + 2]) {
            modelSlugFromUrl = urlParts[sellIndex + 2];
        }
    } else if (urlParts.length === 2 && urlParts[0] === 'sell' && urlParts[1] === brandSlug && encodedOptions) {
        // URL is /sell/{brand}?opts=xxx but should have model slug
        // This happens on refresh from step 3, we need to extract from history
        // For now, we'll just redirect to step 1
        console.warn('Model slug missing in URL with options');
    }
    
    if (modelSlugFromUrl) {
        // Find the model with this slug
        const modelElement = document.querySelector(`[data-model-slug="${modelSlugFromUrl}"]`);
        if (modelElement) {
            const modelId = modelElement.dataset.modelId;
            const modelName = modelElement.dataset.modelName;
            selectedModel = { id: modelId, name: modelName, slug: modelSlugFromUrl };
            
            if (encodedOptions) {
                // We're on step 3, decode options and load step 3
                try {
                    const optionIds = JSON.parse(atob(encodedOptions));
                    // First load step 2 to restore selectedVariations
                    loadStep2(modelId, modelName, modelSlugFromUrl, false, function() {
                        // After step 2 loaded, trigger step 3
                        setTimeout(() => loadStep3(optionIds), 500);
                    });
                } catch (e) {
                    console.error('Error decoding options:', e);
                    loadStep2(modelId, modelName, modelSlugFromUrl, false);
                }
            } else {
                // Just step 2
                loadStep2(modelId, modelName, modelSlugFromUrl, false);
            }
        }
    }

    // Model search functionality - using class toggle instead of inline styles
    function setupModelSearch() {
        const searchInput = document.getElementById('modelSearch');
        if (searchInput) {
            const performSearch = function() {
                const searchTerm = this.value.toLowerCase().trim();
                const modelItems = document.querySelectorAll('.model-item');
                
                let visibleCount = 0;
                modelItems.forEach(item => {
                    const modelName = item.dataset.modelName.toLowerCase();
                    if (searchTerm === '' || modelName.includes(searchTerm)) {
                        item.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        item.classList.add('hidden');
                    }
                });
                
                console.log(`Search: "${searchTerm}" - ${visibleCount} models visible`);
            };
            
            // Add listeners
            searchInput.addEventListener('input', performSearch, false);
            searchInput.addEventListener('keyup', performSearch, false);
            searchInput.addEventListener('change', performSearch, false);
            
            console.log('Model search initialized');
        }
    }
    
    // Initialize search immediately
    setupModelSearch();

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

    function loadStep2(modelId, modelName, modelSlug, pushState = true, callback = null) {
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
                    if (callback) callback();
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
                            <span class="help-link"
                                  data-help-title="${escapeHtml(variation.help_title)}"
                                  data-help-content="${escapeHtml(variation.help_detail_large || '')}">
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
        
        // Add click handlers for help links
        document.querySelectorAll('.help-link').forEach(link => {
            link.addEventListener('click', function() {
                const title = this.dataset.helpTitle;
                const content = this.dataset.helpContent;
                showHelpModal(title, content);
            });
        });
    }

    // Helper function to escape HTML for safe insertion
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML.replace(/"/g, '&quot;').replace(/'/g, '&#39;').replace(/\n/g, ' ');
    }

    // Show help modal
    function showHelpModal(title, content) {
        const modal = document.getElementById('helpModal');
        document.getElementById('helpModalTitle').textContent = title;
        document.getElementById('helpModalContent').textContent = content || 'No additional information available.';
        modal.style.display = 'block';
    }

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

    // Back to step 2
    document.getElementById('backToStep2').addEventListener('click', function() {
        const newUrl = `{{ url('sell') }}/${brandSlug}/${selectedModel.slug}`;
        history.pushState({ step: 2, modelId: selectedModel.id, modelSlug: selectedModel.slug }, '', newUrl);
        showStep2();
    });

    function showStep2() {
        document.getElementById('step1Container').style.display = 'none';
        document.getElementById('step2Container').classList.add('active');
        document.getElementById('step3Container').classList.remove('active');
        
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
    }

    // Continue to step 3
    document.getElementById('continueToStep3').addEventListener('click', function() {
        // Check if all variations have been selected
        const variationCards = document.querySelectorAll('.variation-card');
        const selectedCount = Object.keys(selectedVariations).length;

        if (selectedCount === 0) {
            alert('Please select at least one option before continuing.');
            return;
        }

        // Encode selected options as URL parameters
        const optionIds = Object.values(selectedVariations).map(v => v.optionId);
        const encodedOptions = btoa(JSON.stringify(optionIds)); // Base64 encode
        
        // Update URL with encoded selections
        const newUrl = `{{ url('sell') }}/${brandSlug}/${selectedModel.slug}?opts=${encodedOptions}`;
        history.pushState({ step: 3, modelId: selectedModel.id, modelSlug: selectedModel.slug, options: encodedOptions }, '', newUrl);
        
        // Load step 3
        loadStep3(optionIds);
    });

    function loadStep3(optionIds) {
        // Hide step 2, show step 3
        document.getElementById('step2Container').classList.remove('active');
        document.getElementById('step3Container').classList.add('active');
        
        // Update progress bar
        document.querySelectorAll('.step-bar').forEach((bar, index) => {
            if (index <= 2) {
                bar.classList.add('active');
            } else {
                bar.classList.remove('active');
            }
        });
        
        // Update step header
        document.getElementById('currentStep').textContent = 'STEP 3';
        document.getElementById('stepDescription').textContent = 'Select device condition';
        
        // Show loading spinner
        document.getElementById('loadingSpinnerStep3').classList.add('active');
        document.getElementById('conditionsContent').innerHTML = '';
        
        // Fetch conditions via AJAX
        const conditionsUrl = `{{ url('sell/api/models') }}/${selectedModel.id}/conditions`;
        fetch(conditionsUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ options: optionIds })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('loadingSpinnerStep3').classList.remove('active');
            
            if (data.success) {
                renderConditions(data.conditions);
            } else {
                document.getElementById('conditionsContent').innerHTML = `
                    <div class="alert alert-warning">
                        <strong>No conditions found</strong><br>
                        ${data.message || 'No device conditions available for your selections.'}
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading conditions:', error);
            document.getElementById('loadingSpinnerStep3').classList.remove('active');
            document.getElementById('conditionsContent').innerHTML = `
                <div class="alert alert-danger">
                    <strong>Error loading conditions</strong><br>
                    Please try again or contact support.
                </div>
            `;
        });
    }

    function renderConditions(conditions) {
        let html = `
            <div class="mb-4">
                <h5 class="fw-semibold">Select Your Device Condition</h5>
                <p class="text-muted">Choose the condition that best describes your device</p>
            </div>
        `;

        conditions.forEach(condition => {
            html += `
                <div class="condition-card" data-condition-id="${condition.id}">
                    <div class="d-flex align-items-start">
                        <span class="condition-radio"></span>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-bold mb-1">${condition.name}</h6>
                                    ${condition.short_description ? `<p class="text-muted small mb-0">${condition.short_description}</p>` : ''}
                                </div>
                                <div class="condition-price">₹${parseFloat(condition.price).toLocaleString('en-IN')}</div>
                            </div>
                            ${condition.description ? `
                                <div class="condition-description" id="desc_${condition.id}">
                                    <div class="text-muted small">${condition.description}</div>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `;
        });

        document.getElementById('conditionsContent').innerHTML = html;

        // Add click handlers for condition cards
        document.querySelectorAll('.condition-card').forEach(card => {
            card.addEventListener('click', function() {
                const conditionId = this.dataset.conditionId;
                
                // Find the condition data
                const condition = conditions.find(c => c.id == conditionId);
                
                // Remove selection from all cards and hide all descriptions
                document.querySelectorAll('.condition-card').forEach(c => {
                    c.classList.remove('selected');
                    const desc = c.querySelector('.condition-description');
                    if (desc) {
                        desc.style.display = 'none';
                    }
                });
                
                // Select this card
                this.classList.add('selected');
                
                // Show description with animation
                const descElement = document.getElementById(`desc_${conditionId}`);
                if (descElement) {
                    descElement.style.display = 'block';
                }
                
                // Store selection
                selectedCondition = condition;
            });
        });
    }

    // Continue to step 4 - Show email modal
    document.getElementById('continueToStep4').addEventListener('click', function() {
        if (!selectedCondition) {
            alert('Please select a device condition before continuing.');
            return;
        }

        // Show email modal
        document.getElementById('emailModal').classList.add('active');
        document.getElementById('emailInput').focus();
    });

    // Email modal submit
    document.getElementById('emailModalSubmit').addEventListener('click', function() {
        const email = document.getElementById('emailInput').value.trim();
        
        if (!email || !validateEmail(email)) {
            document.getElementById('emailError').textContent = 'Please enter a valid email address.';
            document.getElementById('emailError').style.display = 'block';
            return;
        }

        // Hide modal and save order
        document.getElementById('emailModal').classList.remove('active');
        findAndSaveOrder(email);
    });

    // Close email modal
    document.getElementById('emailModalClose').addEventListener('click', function() {
        document.getElementById('emailModal').classList.remove('active');
        document.getElementById('emailError').style.display = 'none';
    });

    // Handle Enter key in email input
    document.getElementById('emailInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('emailModalSubmit').click();
        }
    });

    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    function findAndSaveOrder(email) {
        const btn = document.getElementById('continueToStep4');
        const originalText = btn.innerHTML;
        
        // Show processing state
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
        
        // Get selected option IDs
        const optionIds = Object.values(selectedVariations).map(v => v.optionId);
        
        // Save the order
        const saveUrl = `{{ url('sell/api/save-request') }}`;
        fetch(saveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                model_id: selectedModel.id,
                options: optionIds,
                condition_id: selectedCondition.id,
                email: email
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success briefly
                btn.innerHTML = '<i class="bx bx-check me-2"></i>Success!';
                
                // Redirect to order details page using unique_id
                setTimeout(() => {
                    window.location.href = `{{ url('sell/order') }}/${data.unique_id}`;
                }, 500);
            } else {
                btn.disabled = false;
                btn.innerHTML = originalText;
                alert(data.message || 'Error saving request. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error saving request:', error);
            btn.disabled = false;
            btn.innerHTML = originalText;
            alert('Error saving request. Please try again.');
        });
    }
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

<!-- Email Modal -->
<div id="emailModal" class="email-modal">
    <div class="email-modal-content">
        <button class="email-modal-close" id="emailModalClose">&times;</button>
        
        <div class="email-icon mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
        </div>
        
        <h4 class="text-center fw-bold mb-2">Secure Your Offer</h4>
        <p class="text-center text-muted mb-4">
            We'll email you a secure link to complete your transaction and track your device shipment.
            Your information is protected and never shared.
        </p>
        
        <div class="mb-3">
            <label for="emailInput" class="form-label fw-semibold">Email Address</label>
            <input type="email" class="form-control form-control-lg" id="emailInput"
                   placeholder="your.email@example.com" required>
            <div id="emailError" class="text-danger small mt-2" style="display: none;"></div>
        </div>
        
        <button type="button" class="btn btn-lg w-100" id="emailModalSubmit"
                style="background: linear-gradient(135deg, #1a5d24 0%, #91be40 100%); color: white; border: none; font-weight: 600;">
            <i class="bx bx-check-circle me-2"></i>Secure My Offer
        </button>
        
        <p class="text-center text-muted small mt-3 mb-0">
            <i class="bx bx-lock-alt me-1"></i>Your privacy is important to us
        </p>
    </div>
</div>

@endsection
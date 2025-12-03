@extends('layouts.frontapp')

@section('title', 'Your Offer - Fix or Flip')

@section('content')
<style>
/* Celebration Animation */
.celebration-container {
    position: relative;
    overflow: hidden;
    min-height: 100vh;
/*    background: linear-gradient(135deg, #1a5d24 0%, #91be40 100%);*/
}

.confetti {
    position: fixed;
    top: -10px;
    width: 10px;
    height: 10px;
    background: #f0f;
    animation: confetti-fall 3s linear infinite;
    z-index: 999;
}

@keyframes confetti-fall {
    from {
        top: -10px;
        opacity: 1;
    }
    to {
        top: 100vh;
        transform: rotate(360deg);
        opacity: 0.5;
    }
}

.success-card {
    background: white;
    border-radius: 20px;
    padding: 3rem;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    animation: slideUp 0.6s ease-out;
    max-width: 600px;
    margin: 0 auto;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.success-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #1a5d24 0%, #91be40 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 2rem;
    animation: scaleIn 0.5s ease-out 0.3s both;
    box-shadow: 0 8px 20px rgba(26, 93, 36, 0.3);
}

@keyframes scaleIn {
    from {
        transform: scale(0);
    }
    to {
        transform: scale(1);
    }
}

.offer-price {
    font-size: 3.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, #1a5d24 0%, #91be40 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 2rem 0;
    animation: fadeIn 0.8s ease-out 0.6s both;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.timer-box {
    background: #fff3cd;
    border: 2px solid #ffc107;
    border-radius: 10px;
    padding: 1rem;
    margin: 1.5rem 0;
}

.summary-card {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 1.5rem;
    margin-top: 2rem;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid #dee2e6;
}

.summary-item:last-child {
    border-bottom: none;
}

/* Generate confetti with fixed positioning */
.confetti:nth-child(1) { left: 10%; animation-delay: 0s; background: #1a5d24; }
.confetti:nth-child(2) { left: 20%; animation-delay: 0.2s; background: #91be40; }
.confetti:nth-child(3) { left: 30%; animation-delay: 0.4s; background: #f44336; }
.confetti:nth-child(4) { left: 40%; animation-delay: 0.6s; background: #e91e63; }
.confetti:nth-child(5) { left: 50%; animation-delay: 0.8s; background: #9c27b0; }
.confetti:nth-child(6) { left: 60%; animation-delay: 1s; background: #3f51b5; }
.confetti:nth-child(7) { left: 70%; animation-delay: 1.2s; background: #2196f3; }
.confetti:nth-child(8) { left: 80%; animation-delay: 1.4s; background: #00bcd4; }
.confetti:nth-child(9) { left: 90%; animation-delay: 1.6s; background: #1a5d24; }
.confetti:nth-child(10) { left: 15%; animation-delay: 0.3s; background: #91be40; }
.confetti:nth-child(11) { left: 25%; animation-delay: 0.5s; background: #8bc34a; }
.confetti:nth-child(12) { left: 35%; animation-delay: 0.7s; background: #cddc39; }
.confetti:nth-child(13) { left: 45%; animation-delay: 0.9s; background: #ffeb3b; }
.confetti:nth-child(14) { left: 55%; animation-delay: 1.1s; background: #ffc107; }
.confetti:nth-child(15) { left: 65%; animation-delay: 1.3s; background: #ff9800; }
.confetti:nth-child(16) { left: 75%; animation-delay: 1.5s; background: #ff5722; }
.confetti:nth-child(17) { left: 85%; animation-delay: 1.7s; background: #1a5d24; }
.confetti:nth-child(18) { left: 95%; animation-delay: 1.9s; background: #91be40; }

/* Modal Styles */
.help-modal {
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

.help-modal.active {
    display: flex;
}

.help-modal-content {
    background-color: white;
    padding: 2.5rem;
    border-radius: 16px;
    width: 90%;
    max-width: 600px;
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

.help-modal-close {
    position: absolute;
    right: 1.5rem;
    top: 1.5rem;
    font-size: 28px;
    color: #999;
    cursor: pointer;
    background: none;
    border: none;
    line-height: 1;
    font-weight: bold;
}

.help-modal-close:hover {
    color: #333;
}

.email-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}
</style>

<div class="celebration-container d-flex align-items-center justify-content-center py-5" style="background:#f8f9fa;">
    <!-- Confetti - only show for pending orders -->
    @if($sellRequest->status === 'pending')
        @for($i = 1; $i <= 18; $i++)
            <div class="confetti"></div>
        @endfor
    @endif

    <div class="container">
        <div class="success-card">
            <!-- Success Icon -->
            <div class="success-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>

            <!-- Title -->
            <h1 class="text-center fw-bold mb-3">Congratulations!</h1>
            <p class="text-center text-muted fs-5 mb-4">Your offer is ready, claim your cash!</p>

            <!-- Offer Price -->
            <div class="text-center">
                <div class="offer-price">₹{{ number_format($sellRequest->brandModelPrice->price, 2) }}</div>
            </div>

            <!-- Email Display -->
            <div class="text-center mb-4">
                <p class="text-muted">Offer secured for:</p>
                <p class="fw-bold fs-5">{{ $sellRequest->email }}</p>
            </div>

            <!-- Timer Box -->
            @php
                $createdAt = \Carbon\Carbon::parse($sellRequest->created_at);
                $expiresAt = $createdAt->copy()->addDays(2);
                $now = \Carbon\Carbon::now();
                $isExpired = $now->greaterThan($expiresAt);
                
                if (!$isExpired) {
                    $diff = $now->diff($expiresAt);
                    $daysLeft = $diff->d;
                    $hoursLeft = $diff->h;
                    $minutesLeft = $diff->i;
                    
                    if ($daysLeft > 0) {
                        $timeLeft = $daysLeft . ' day' . ($daysLeft > 1 ? 's' : '');
                        if ($hoursLeft > 0) {
                            $timeLeft .= ' and ' . $hoursLeft . ' hour' . ($hoursLeft > 1 ? 's' : '');
                        }
                    } else if ($hoursLeft > 0) {
                        $timeLeft = $hoursLeft . ' hour' . ($hoursLeft > 1 ? 's' : '');
                        if ($minutesLeft > 0) {
                            $timeLeft .= ' and ' . $minutesLeft . ' minute' . ($minutesLeft > 1 ? 's' : '');
                        }
                    } else {
                        $timeLeft = $minutesLeft . ' minute' . ($minutesLeft > 1 ? 's' : '');
                    }
                }
            @endphp
            
            @if($isExpired)
                <div class="timer-box text-center" style="background: #f8d7da; border-color: #dc3545;">
                    <p class="mb-0 fw-semibold text-danger">
                        ⏰ <strong>Order Expired</strong>
                    </p>
                    <p class="mb-0 small text-muted">This offer is no longer valid. Please submit a new request.</p>
                </div>
            @else
                <div class="timer-box text-center">
                    <p class="mb-0 fw-semibold text-dark">
                        ⏰ Your guaranteed price expires in <strong>{{ $timeLeft }}</strong>
                    </p>
                    <p class="mb-0 small text-muted">Lock in your offer now before it's gone!</p>
                </div>
            @endif

            <!-- Order Summary -->
            <div class="summary-card">
                <h5 class="fw-bold mb-3">Order Summary</h5>
                
                <div class="summary-item">
                    <span class="text-muted">Brand</span>
                    <span class="fw-semibold">{{ $sellRequest->brandModelPrice->brandModel->brand->name }}</span>
                </div>
                
                <div class="summary-item">
                    <span class="text-muted">Model</span>
                    <span class="fw-semibold">{{ $sellRequest->brandModelPrice->brandModel->name }}</span>
                </div>

                @php
                    $price = $sellRequest->brandModelPrice;
                    $variationDetails = [];
                    
                    for($i = 1; $i <= 7; $i++) {
                        if($price->{"variation_option_id_$i"}) {
                            $option = \App\Models\VariationOption::find($price->{"variation_option_id_$i"});
                            if($option) {
                                $variation = \App\Models\Variation::find($price->{"variation_id_$i"});
                                if($variation) {
                                    $variationDetails[] = [
                                        'title' => $variation->title,
                                        'option' => $option->name
                                    ];
                                }
                            }
                        }
                    }
                @endphp

                @foreach($variationDetails as $detail)
                <div class="summary-item">
                    <span class="text-muted">{{ $detail['title'] }}</span>
                    <span class="fw-semibold">{{ $detail['option'] }}</span>
                </div>
                @endforeach
                
                <div class="summary-item">
                    <span class="text-muted">Condition</span>
                    <span class="fw-semibold">{{ $sellRequest->brandModelPrice->deviceCondition->name }}</span>
                </div>
                
                <div class="summary-item border-top pt-3 mt-2">
                    <span class="fw-bold fs-5">Final Offer</span>
                    <span class="fw-bold fs-4 text-success">₹{{ number_format($sellRequest->brandModelPrice->price, 2) }}</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-4">
                @if($sellRequest->status === 'in process')
                    <div class="alert alert-success text-center">
                        <i class="bx bx-check-circle me-2 fs-4"></i>
                        <strong>Order In Process!</strong><br>
                        <small>We have received your details and will contact you soon.</small>
                    </div>
                @elseif(!$isExpired && $sellRequest->status === 'pending')
                    <button class="btn btn-lg w-100 mb-2" id="acceptOfferBtn" style="background: linear-gradient(135deg, #1a5d24 0%, #91be40 100%); color: white; border: none; font-weight: 600;">
                        <i class="bx bx-check-circle me-2"></i>Accept Offer & Continue
                    </button>
                @elseif($isExpired)
                    <a href="{{ route('sell.index') }}" class="btn btn-lg w-100 mb-2" style="background: #6c757d; color: white; border: none; font-weight: 600;">
                        <i class="bx bx-refresh me-2"></i>Submit New Request
                    </a>
                @endif
                <a href="{{ route('sell.index') }}" class="btn btn-outline-dark w-100">
                    Sell Another Device
                </a>
            </div>

            <!-- Request Details -->
            <div class="text-center mt-4">
                <small class="text-muted">
                    Request ID: #{{ str_pad($sellRequest->id, 6, '0', STR_PAD_LEFT) }} | 
                    Status: <span class="badge bg-warning text-dark">{{ ucfirst($sellRequest->status) }}</span>
                </small>
            </div>
        </div>
    </div>
</div>

<script>
// Add more confetti dynamically - only for pending status
@if($sellRequest->status === 'pending')
for(let i = 0; i < 30; i++) {
    const confetti = document.createElement('div');
    confetti.className = 'confetti';
    confetti.style.position = 'fixed';
    confetti.style.top = '-10px';
    confetti.style.left = Math.random() * 100 + '%';
    confetti.style.width = (Math.random() * 10 + 5) + 'px';
    confetti.style.height = (Math.random() * 10 + 5) + 'px';
    confetti.style.animationDelay = Math.random() * 3 + 's';
    confetti.style.animationDuration = (Math.random() * 2 + 2) + 's';
    confetti.style.backgroundColor = `hsl(${Math.random() * 360}, 70%, 60%)`;
    confetti.style.zIndex = '999';
    document.body.appendChild(confetti);
}
@endif

@if(!$isExpired && $sellRequest->status === 'pending')
// Wrap in DOMContentLoaded to ensure elements exist
document.addEventListener('DOMContentLoaded', function() {
    // Handle Accept Offer button
    const acceptBtn = document.getElementById('acceptOfferBtn');
    if (acceptBtn) {
        acceptBtn.addEventListener('click', function() {
            document.getElementById('userDetailsModal').classList.add('active');
            document.getElementById('firstName').focus();
        });
    }

    // Close user details modal
    const closeBtn = document.getElementById('userDetailsModalClose');
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            document.getElementById('userDetailsModal').classList.remove('active');
            document.getElementById('userDetailsError').style.display = 'none';
        });
    }

    // Submit user details
    const submitBtn = document.getElementById('userDetailsSubmit');
    if (submitBtn) {
        submitBtn.addEventListener('click', function() {
    const firstName = document.getElementById('firstName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const address = document.getElementById('address').value.trim();
    
    // Validation
    if (!firstName || !lastName || !phone || !address) {
        document.getElementById('userDetailsError').textContent = 'All fields are required.';
        document.getElementById('userDetailsError').style.display = 'block';
        return;
    }
    
    const btn = this;
    const originalText = btn.innerHTML;
    
    // Show processing state
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
    
    // Save user details
    fetch(`{{ url('sell/api/order') }}/{{ $sellRequest->unique_id }}/update-details`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            first_name: firstName,
            last_name: lastName,
            phone: phone,
            address: address
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            btn.innerHTML = '<i class="bx bx-check me-2"></i>Success!';
            setTimeout(() => {
                document.getElementById('userDetailsModal').classList.remove('active');
                alert('Your details have been saved! We will contact you soon.');
                location.reload();
            }, 800);
        } else {
            btn.disabled = false;
            btn.innerHTML = originalText;
            document.getElementById('userDetailsError').textContent = data.message || 'Error saving details.';
            document.getElementById('userDetailsError').style.display = 'block';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        btn.disabled = false;
        btn.innerHTML = originalText;
        document.getElementById('userDetailsError').textContent = 'Error saving details. Please try again.';
        document.getElementById('userDetailsError').style.display = 'block';
    });
        });
    }
});
@endif
</script>

<!-- User Details Modal - only render for pending orders -->
@if(!$isExpired && $sellRequest->status === 'pending')
<div id="userDetailsModal" class="help-modal">
    <div class="help-modal-content" style="max-width: 600px;">
        <span class="help-modal-close" id="userDetailsModalClose">&times;</span>
        
        <div class="text-center mb-4">
            <div class="email-icon" style="width: 70px; height: 70px; background: linear-gradient(135deg, #1a5d24 0%, #91be40 100%);">
                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
            <h4 class="fw-bold mb-2">Complete Your Information</h4>
            <p class="text-muted">We need a few more details to process your offer</p>
        </div>
        
        <div id="userDetailsError" class="alert alert-danger" style="display: none;"></div>
        
        <div class="row g-3">
            <div class="col-md-6">
                <label for="firstName" class="form-label fw-semibold">First Name *</label>
                <input type="text" class="form-control" id="firstName" placeholder="John" required>
            </div>
            <div class="col-md-6">
                <label for="lastName" class="form-label fw-semibold">Last Name *</label>
                <input type="text" class="form-control" id="lastName" placeholder="Doe" required>
            </div>
            <div class="col-12">
                <label for="phone" class="form-label fw-semibold">Phone Number *</label>
                <input type="tel" class="form-control" id="phone" placeholder="+1 (555) 123-4567" required>
            </div>
            <div class="col-12">
                <label for="address" class="form-label fw-semibold">Full Address *</label>
                <textarea class="form-control" id="address" rows="3" placeholder="123 Main St, City, State, ZIP" required></textarea>
            </div>
        </div>
        
        <button type="button" class="btn btn-lg w-100 mt-4" id="userDetailsSubmit"
                style="background: linear-gradient(135deg, #1a5d24 0%, #91be40 100%); color: white; border: none; font-weight: 600;">
            <i class="bx bx-dollar-circle me-2"></i>Get Paid
        </button>
    </div>
</div>
@endif

@endsection
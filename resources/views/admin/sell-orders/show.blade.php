@extends('layouts.adminapp')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold mb-0">Sell Order Details</h4>
                    <p class="text-muted">Order ID: {{ $order->unique_id }}</p>
                </div>
                <div>
                    <a href="{{ route('admin.sell-orders.index') }}" class="btn btn-outline-secondary">
                        <i class="bx bx-arrow-back me-2"></i>Back to Orders
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Order Information -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Order ID</label>
                            <input type="text" class="form-control" value="{{ $order->unique_id }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <div>
                                @if($order->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($order->status === 'in process')
                                    <span class="badge bg-info">In Process</span>
                                @elseif($order->status === 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Created At</label>
                            <input type="text" class="form-control" value="{{ $order->created_at->format('M d, Y H:i') }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Price Offer</label>
                            <input type="text" class="form-control fw-bold text-success" value="₹{{ number_format($order->brandModelPrice->price, 2) }}" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="text" class="form-control" value="{{ $order->email }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone</label>
                            <input type="text" class="form-control" value="{{ $order->phone ?? 'Not provided' }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">First Name</label>
                            <input type="text" class="form-control" value="{{ $order->first_name ?? 'Not provided' }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Last Name</label>
                            <input type="text" class="form-control" value="{{ $order->last_name ?? 'Not provided' }}" readonly>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Address</label>
                            <textarea class="form-control" rows="2" readonly>{{ $order->address ?? 'Not provided' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Device Information -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Device Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%">Brand:</th>
                            <td>{{ $order->brandModelPrice->brandModel->brand->name }}</td>
                        </tr>
                        <tr>
                            <th>Model:</th>
                            <td>{{ $order->brandModelPrice->brandModel->name }}</td>
                        </tr>
                        
                        @php
                            $price = $order->brandModelPrice;
                            for($i = 1; $i <= 7; $i++) {
                                if($price->{"variation_option_id_$i"}) {
                                    $option = \App\Models\VariationOption::find($price->{"variation_option_id_$i"});
                                    if($option) {
                                        $variation = \App\Models\Variation::find($price->{"variation_id_$i"});
                                        if($variation) {
                                            echo '<tr><th>' . $variation->title . ':</th><td>' . $option->name . '</td></tr>';
                                        }
                                    }
                                }
                            }
                        @endphp
                        
                        <tr>
                            <th>Condition:</th>
                            <td>
                                <span class="badge bg-primary">{{ $order->brandModelPrice->deviceCondition->name }}</span>
                            </td>
                        </tr>
                        <tr class="table-active">
                            <th>Final Price:</th>
                            <td class="fw-bold text-success fs-5">₹{{ number_format($order->brandModelPrice->price, 2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" onclick="updateStatus('in process')">
                            <i class="bx bx-hourglass me-2"></i>Mark as In Process
                        </button>
                        <button class="btn btn-success" onclick="updateStatus('completed')">
                            <i class="bx bx-check-circle me-2"></i>Mark as Completed
                        </button>
                        <button class="btn btn-danger" onclick="updateStatus('rejected')">
                            <i class="bx bx-x-circle me-2"></i>Mark as Rejected
                        </button>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h6 class="fw-bold mb-3">Timeline</h6>
                    <div class="timeline-item">
                        <p class="text-muted small mb-1">Order Created</p>
                        <p class="fw-semibold">{{ $order->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    @if($order->updated_at != $order->created_at)
                    <div class="timeline-item mt-3">
                        <p class="text-muted small mb-1">Last Updated</p>
                        <p class="fw-semibold">{{ $order->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateStatus(newStatus) {
    if (confirm(`Are you sure you want to mark this order as "${newStatus}"?`)) {
        // You can implement the status update functionality here
        alert('Status update functionality will be implemented.');
    }
}
</script>
@endsection
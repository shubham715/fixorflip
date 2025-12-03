@extends('layouts.adminapp')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        @if($filter === 'pending')
                            Pending Sell Orders
                        @elseif($filter === 'in process')
                            In Process Sell Orders
                        @else
                            All Sell Orders
                        @endif
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-hover" id="sellOrdersTable">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Device</th>
                                    <th>Condition</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#sellOrdersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.sell-orders.getOrders') }}",
            data: function(d) {
                d.filter = "{{ $filter }}";
            }
        },
        columns: [
            { data: 'unique_id', name: 'unique_id' },
            { data: 'customer', name: 'customer' },
            { data: 'device', name: 'device' },
            { data: 'condition', name: 'condition' },
            { data: 'price', name: 'price' },
            { data: 'status', name: 'status' },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[6, 'desc']]
    });
});

function viewOrder(uniqueId) {
    window.location.href = "{{ url('admin/sell-orders') }}/" + uniqueId;
}
</script>
@endpush
@extends('layouts.adminapp')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <!-- Employee Statistics Cards -->
        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="icon-base bx bx-group"></i>
                            </span>
                        </div>
                        <div class="card-info">
                            <h5 class="card-title mb-0">0</h5>
                            <small class="text-muted">Total Employees</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="icon-base bx bx-check-circle"></i>
                            </span>
                        </div>
                        <div class="card-info">
                            <h5 class="card-title mb-0">0</h5>
                            <small class="text-muted">Active Employees</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-secondary">
                                <i class="icon-base bx bx-x-circle"></i>
                            </span>
                        </div>
                        <div class="card-info">
                            <h5 class="card-title mb-0">0</h5>
                            <small class="text-muted">Inactive Employees</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Salary Slips -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Recent Salary Slips</h5>
                    <a href="#" class="btn btn-primary btn-sm">View More</a>
                </div>
                <div class="card-body">
                  
                </div>
            </div>
        </div>
    </div>
</div>
<style>
  .table.table-striped thead th {
  background: #322372;
  color: #fff;
}
@media (max-width: 768px) {
  .container-xxl.flex-grow-1.container-p-y {
	padding: 10px;
}

.card-header.d-flex.align-items-center.justify-content-between {
  padding: 15px;
}
.card-body {
  padding: 15px;
}

.table.table-striped th,.table.table-striped td {
  padding: 10px;
}
}
</style>
@endsection
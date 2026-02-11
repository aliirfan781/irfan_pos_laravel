@extends('layouts.main')

@section('content')
    <div class="container-fluid">

        <div class="mb-4">
            <h2 class="fw-bold">Dashboard</h2>
            <p class="text-muted mb-0">Business overview & performance</p>
        </div>

        {{-- COUNTS --}}
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Products</h6>
                        <h3 class="fw-bold">{{ $totalProducts }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Customers</h6>
                        <h3 class="fw-bold">{{ $totalCustomers }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Sales with Due</h6>
                        <h3 class="fw-bold text-danger">{{ $dueSales }}</h3>
                    </div>
                </div>
            </div>

            {{-- Inventory (can be hidden later for non-admins) --}}
            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Inventory Value</h6>
                        <h3 class="fw-bold">
                            {{ number_format($inventoryValue ?? 0) }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- SALES ANALYTICS --}}
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white shadow-sm border-0">
                    <div class="card-body">
                        <h6>Today Sales</h6>
                        <h4 class="fw-bold">{{ number_format($dailySales) }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white shadow-sm border-0">
                    <div class="card-body">
                        <h6>This Week</h6>
                        <h4 class="fw-bold">{{ number_format($weeklySales) }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-white shadow-sm border-0">
                    <div class="card-body">
                        <h6>This Month</h6>
                        <h4 class="fw-bold">{{ number_format($monthlySales) }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-dark text-white shadow-sm border-0">
                    <div class="card-body">
                        <h6>This Year</h6>
                        <h4 class="fw-bold">{{ number_format($yearlySales) }}</h4>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

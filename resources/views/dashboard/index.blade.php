@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    <h2 class="section-header">Dashboard Overview</h2>

    <!-- Stats Section -->
    <div class="row g-4">
        <!-- Products -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--stat-products-bg); color: var(--stat-products-color);">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="stat-title">Products</div>
                <div class="stat-value">{{ $stats['products'] }}</div>
            </div>
        </div>

        <!-- Clients -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--stat-clients-bg); color: var(--stat-clients-color);">
                    <i class="fas fa-user-group"></i>
                </div>
                <div class="stat-title">Clients</div>
                <div class="stat-value">{{ $stats['clients'] }}</div>
            </div>
        </div>

        <!-- Sales Today -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--stat-sales-bg); color: var(--stat-sales-color);">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="stat-title">Sales Today</div>
                <div class="stat-value">{{ $stats['sales_today'] }}</div>
            </div>
        </div>

        <!-- Staff Present -->
        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon" style="background: var(--stat-attendance-bg); color: var(--stat-attendance-color);">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-title">Staff Present</div>
                <div class="stat-value">{{ $stats['staff_present'] }}</div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 d-flex align-items-center">
                    <i class="fas fa-bolt me-2 text-warning"></i>
                    <h5 class="mb-0 fw-semibold text-dark">Recent Activity</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-0">No recent activity.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
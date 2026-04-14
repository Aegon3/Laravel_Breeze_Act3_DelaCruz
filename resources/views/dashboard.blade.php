@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="mb-4">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Welcome back, {{ Auth::user()->name }}! Here's your rice shop overview.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-g1">
            <i class="bi bi-bag-fill stat-icon"></i>
            <div class="stat-number">{{ $totalRice }}</div>
            <div class="stat-label">Rice Products</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-g2">
            <i class="bi bi-cart3 stat-icon"></i>
            <div class="stat-number">{{ $totalOrders }}</div>
            <div class="stat-label">Total Orders</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-g3">
            <i class="bi bi-cash-coin stat-icon"></i>
            <div class="stat-number">₱{{ number_format($totalRevenue, 0) }}</div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-g4">
            <i class="bi bi-hourglass-split stat-icon"></i>
            <div class="stat-number">{{ $pendingOrders }}</div>
            <div class="stat-label">Pending Orders</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cart3 me-2 text-success"></i>Recent Orders</span>
                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-success">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th class="ps-3">Customer</th><th>Rice</th><th>Qty (kg)</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td class="ps-3"><div class="fw-semibold" style="font-size:0.875rem;">{{ $order->customer_name }}</div></td>
                                <td style="font-size:0.82rem;">{{ $order->rice->name ?? 'N/A' }}</td>
                                <td style="font-size:0.85rem;">{{ $order->quantity_kg }} kg</td>
                                <td class="fw-semibold" style="font-size:0.85rem;">₱{{ number_format($order->total_amount, 2) }}</td>
                                <td><span class="badge rounded-pill badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No orders yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cash-coin me-2 text-success"></i>Recent Payments</span>
                <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-success">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th class="ps-3">Customer</th><th>Amount</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($recentPayments as $payment)
                            <tr>
                                <td class="ps-3" style="font-size:0.82rem;">{{ $payment->order->customer_name ?? 'N/A' }}</td>
                                <td class="fw-semibold" style="font-size:0.85rem;">₱{{ number_format($payment->amount_paid, 2) }}</td>
                                <td><span class="badge rounded-pill badge-{{ $payment->status }}">{{ ucfirst($payment->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">No payments yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

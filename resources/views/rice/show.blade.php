@extends('layouts.app')
@section('title', 'Rice Details')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">{{ $rice->name }}</h1><p class="page-subtitle">Rice product details and order history</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('rice.edit', $rice) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> Edit</a>
        <a href="{{ route('rice.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><i class="bi bi-info-circle me-2 text-success"></i>Product Info</div>
            <div class="card-body">
                <dl class="row mb-0" style="font-size:0.875rem;">
                    <dt class="col-5 text-muted fw-normal">Name</dt><dd class="col-7 fw-semibold">{{ $rice->name }}</dd>
                    <dt class="col-5 text-muted fw-normal">Price/kg</dt><dd class="col-7 fw-semibold text-success">₱{{ number_format($rice->price_per_kg, 2) }}</dd>
                    <dt class="col-5 text-muted fw-normal">Stock</dt>
                    <dd class="col-7">
                        <span class="fw-bold fs-5 {{ $rice->stock_quantity < 50 ? 'text-danger' : 'text-success' }}">{{ number_format($rice->stock_quantity, 1) }} kg</span>
                        @if($rice->stock_quantity < 50)<span class="badge bg-danger ms-1">LOW</span>@endif
                    </dd>
                    <dt class="col-5 text-muted fw-normal">Status</dt>
                    <dd class="col-7"><span class="badge rounded-pill badge-{{ $rice->status }}">{{ ucfirst($rice->status) }}</span></dd>
                    @if($rice->description)
                    <dt class="col-5 text-muted fw-normal">Description</dt>
                    <dd class="col-7">{{ $rice->description }}</dd>
                    @endif
                    <dt class="col-5 text-muted fw-normal">Added</dt>
                    <dd class="col-7" style="font-size:0.78rem;">{{ $rice->created_at->format('M d, Y') }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cart3 me-2 text-success"></i>Order History</span>
                <a href="{{ route('orders.create') }}" class="btn btn-sm btn-outline-success">+ New Order</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th class="ps-3">Customer</th><th>Qty (kg)</th><th>Total</th><th>Status</th><th>Payment</th></tr></thead>
                        <tbody>
                            @forelse($rice->orders as $order)
                            <tr>
                                <td class="ps-3 fw-semibold" style="font-size:0.875rem;">{{ $order->customer_name }}</td>
                                <td style="font-size:0.85rem;">{{ $order->quantity_kg }} kg</td>
                                <td class="fw-semibold" style="font-size:0.85rem;">₱{{ number_format($order->total_amount, 2) }}</td>
                                <td><span class="badge rounded-pill badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                                <td>
                                    @if($order->payment)
                                        <span class="badge rounded-pill badge-{{ $order->payment->status }}">{{ ucfirst($order->payment->status) }}</span>
                                    @else
                                        <span class="text-muted" style="font-size:0.78rem;">No payment</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No orders for this product.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

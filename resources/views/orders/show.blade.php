@extends('layouts.app')
@section('title', 'Order Details')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Order #{{ $order->id }}</h1><p class="page-subtitle">Full order details</p></div>
    <div class="d-flex gap-2">
        @if(!$order->payment)
            <a href="{{ route('payments.create') }}" class="btn btn-success"><i class="bi bi-cash-coin me-1"></i> Add Payment</a>
        @endif
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-person me-2 text-success"></i>Customer Info</div>
            <div class="card-body">
                <dl class="row mb-0" style="font-size:0.875rem;">
                    <dt class="col-5 text-muted fw-normal">Name</dt><dd class="col-7 fw-semibold">{{ $order->customer_name }}</dd>
                    <dt class="col-5 text-muted fw-normal">Phone</dt><dd class="col-7">{{ $order->customer_phone ?? '—' }}</dd>
                    <dt class="col-5 text-muted fw-normal">Email</dt><dd class="col-7">{{ $order->customer_email ?? '—' }}</dd>
                </dl>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><i class="bi bi-cart3 me-2 text-success"></i>Order Info</div>
            <div class="card-body">
                <dl class="row mb-0" style="font-size:0.875rem;">
                    <dt class="col-5 text-muted fw-normal">Rice</dt><dd class="col-7 fw-semibold">{{ $order->rice->name ?? 'N/A' }}</dd>
                    <dt class="col-5 text-muted fw-normal">Quantity</dt><dd class="col-7">{{ $order->quantity_kg }} kg</dd>
                    <dt class="col-5 text-muted fw-normal">Price/kg</dt><dd class="col-7">₱{{ number_format($order->price_per_kg, 2) }}</dd>
                    <dt class="col-5 text-muted fw-normal">Total</dt><dd class="col-7 fw-bold text-success fs-5">₱{{ number_format($order->total_amount, 2) }}</dd>
                    <dt class="col-5 text-muted fw-normal">Status</dt><dd class="col-7"><span class="badge rounded-pill badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></dd>
                    <dt class="col-5 text-muted fw-normal">Notes</dt><dd class="col-7">{{ $order->notes ?? '—' }}</dd>
                    <dt class="col-5 text-muted fw-normal">Ordered By</dt><dd class="col-7">{{ $order->user->name ?? 'N/A' }}</dd>
                    <dt class="col-5 text-muted fw-normal">Date</dt><dd class="col-7" style="font-size:0.78rem;">{{ $order->created_at->format('M d, Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-cash-coin me-2 text-success"></i>Payment Info</div>
            <div class="card-body">
                @if($order->payment)
                <dl class="row mb-0" style="font-size:0.875rem;">
                    <dt class="col-5 text-muted fw-normal">Amount Paid</dt><dd class="col-7 fw-bold text-success fs-5">₱{{ number_format($order->payment->amount_paid, 2) }}</dd>
                    <dt class="col-5 text-muted fw-normal">Method</dt><dd class="col-7">{{ ucwords(str_replace('_',' ', $order->payment->payment_method)) }}</dd>
                    <dt class="col-5 text-muted fw-normal">Status</dt><dd class="col-7"><span class="badge rounded-pill badge-{{ $order->payment->status }}">{{ ucfirst($order->payment->status) }}</span></dd>
                    <dt class="col-5 text-muted fw-normal">Paid At</dt><dd class="col-7">{{ $order->payment->paid_at ? $order->payment->paid_at->format('M d, Y H:i') : '—' }}</dd>
                    <dt class="col-5 text-muted fw-normal">Notes</dt><dd class="col-7">{{ $order->payment->notes ?? '—' }}</dd>
                </dl>
                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('payments.edit', $order->payment) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i> Edit Payment</a>
                    <a href="{{ route('payments.show', $order->payment) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye me-1"></i> View</a>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-cash-coin fs-2 text-muted opacity-25 d-block mb-2"></i>
                    <p class="text-muted mb-3">No payment recorded for this order.</p>
                    <a href="{{ route('payments.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i> Record Payment</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

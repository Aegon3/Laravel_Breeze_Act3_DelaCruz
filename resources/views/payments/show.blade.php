@extends('layouts.app')
@section('title', 'Payment Details')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Payment #{{ $payment->id }}</h1><p class="page-subtitle">Full payment transaction details</p></div>
    <div class="d-flex gap-2">
        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i> Edit</a>
        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
    </div>
</div>
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card">
    <div class="card-header"><i class="bi bi-receipt me-2 text-success"></i>Transaction Details</div>
    <div class="card-body">
        <dl class="row mb-0" style="font-size:0.9rem;">
            <dt class="col-5 text-muted fw-normal">Payment ID</dt><dd class="col-7 fw-semibold">#{{ $payment->id }}</dd>
            <dt class="col-5 text-muted fw-normal">Customer</dt><dd class="col-7 fw-semibold">{{ $payment->order->customer_name ?? 'N/A' }}</dd>
            <dt class="col-5 text-muted fw-normal">Rice Product</dt><dd class="col-7">{{ $payment->order->rice->name ?? 'N/A' }}</dd>
            <dt class="col-5 text-muted fw-normal">Quantity</dt><dd class="col-7">{{ $payment->order->quantity_kg ?? '—' }} kg</dd>
            <dt class="col-5 text-muted fw-normal">Order Total</dt><dd class="col-7">₱{{ number_format($payment->order->total_amount ?? 0, 2) }}</dd>
            <dt class="col-5 text-muted fw-normal">Amount Paid</dt>
            <dd class="col-7"><span class="fw-bold fs-4 text-success">₱{{ number_format($payment->amount_paid, 2) }}</span></dd>
            <dt class="col-5 text-muted fw-normal">Method</dt><dd class="col-7">{{ ucwords(str_replace('_',' ', $payment->payment_method)) }}</dd>
            <dt class="col-5 text-muted fw-normal">Status</dt>
            <dd class="col-7"><span class="badge rounded-pill badge-{{ $payment->status }} px-3 py-2">{{ ucfirst($payment->status) }}</span></dd>
            <dt class="col-5 text-muted fw-normal">Paid At</dt><dd class="col-7">{{ $payment->paid_at ? $payment->paid_at->format('F d, Y H:i') : '—' }}</dd>
            <dt class="col-5 text-muted fw-normal">Recorded By</dt><dd class="col-7">{{ $payment->user->name ?? 'N/A' }}</dd>
            <dt class="col-5 text-muted fw-normal">Notes</dt><dd class="col-7">{{ $payment->notes ?? '—' }}</dd>
        </dl>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <a href="{{ route('orders.show', $payment->order) }}" class="btn btn-sm btn-outline-success">
            <i class="bi bi-cart3 me-1"></i> View Order
        </a>
        <form method="POST" action="{{ route('payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i> Delete</button>
        </form>
    </div>
</div>
</div></div>
@endsection

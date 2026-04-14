@extends('layouts.app')
@section('title', 'Edit Payment')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Edit Payment</h1><p class="page-subtitle">Update payment #{{ $payment->id }}</p></div>
    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-header"><i class="bi bi-pencil me-2 text-success"></i>Edit Payment Details</div>
<div class="card-body p-4">

<!-- Order summary -->
<div class="p-3 rounded-3 mb-4" style="background:#f0fff0;border:1px solid #c3e6cb;">
    <div class="row" style="font-size:0.85rem;">
        <div class="col-6"><span class="text-muted">Customer:</span> <span class="fw-semibold">{{ $payment->order->customer_name }}</span></div>
        <div class="col-6"><span class="text-muted">Rice:</span> <span class="fw-semibold">{{ $payment->order->rice->name ?? 'N/A' }}</span></div>
        <div class="col-6 mt-1"><span class="text-muted">Quantity:</span> <span class="fw-semibold">{{ $payment->order->quantity_kg }} kg</span></div>
        <div class="col-6 mt-1"><span class="text-muted">Order Total:</span> <span class="fw-bold text-success">₱{{ number_format($payment->order->total_amount, 2) }}</span></div>
    </div>
</div>

<form method="POST" action="{{ route('payments.update', $payment) }}">@csrf @method('PUT')
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Amount Paid (₱) <span class="text-danger">*</span></label>
        <input type="number" name="amount_paid" step="0.01" min="0" class="form-control @error('amount_paid') is-invalid @enderror" value="{{ old('amount_paid', $payment->amount_paid) }}" required>
        @error('amount_paid')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Payment Method <span class="text-danger">*</span></label>
        <select name="payment_method" class="form-select" required>
            <option value="cash"          {{ old('payment_method',$payment->payment_method) == 'cash'          ? 'selected':'' }}>💵 Cash</option>
            <option value="gcash"         {{ old('payment_method',$payment->payment_method) == 'gcash'         ? 'selected':'' }}>📱 GCash</option>
            <option value="bank_transfer" {{ old('payment_method',$payment->payment_method) == 'bank_transfer' ? 'selected':'' }}>🏦 Bank Transfer</option>
            <option value="check"         {{ old('payment_method',$payment->payment_method) == 'check'         ? 'selected':'' }}>📋 Check</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Payment Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select" required>
            <option value="paid"   {{ old('status',$payment->status) == 'paid'   ? 'selected':'' }}>✅ Paid</option>
            <option value="unpaid" {{ old('status',$payment->status) == 'unpaid' ? 'selected':'' }}>⏳ Unpaid</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="2" class="form-control">{{ old('notes', $payment->notes) }}</textarea>
    </div>
</div>
<hr class="my-4">
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Update Payment</button>
    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
</form>
</div></div></div></div>
@endsection

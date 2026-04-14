@extends('layouts.app')
@section('title', 'Record Payment')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Record Payment</h1><p class="page-subtitle">Process payment for an order</p></div>
    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-header"><i class="bi bi-cash-coin me-2 text-success"></i>Payment Details</div>
<div class="card-body p-4">
<form method="POST" action="{{ route('payments.store') }}">@csrf
<div class="row g-3">
    <div class="col-12">
        <label class="form-label">Select Order <span class="text-danger">*</span></label>
        <select name="order_id" id="order_id" class="form-select @error('order_id') is-invalid @enderror" required>
            <option value="">Select an order...</option>
            @foreach($orders as $order)
                <option value="{{ $order->id }}"
                    data-total="{{ $order->total_amount }}"
                    {{ old('order_id') == $order->id ? 'selected' : '' }}>
                    #{{ $order->id }} — {{ $order->customer_name }} | {{ $order->rice->name ?? 'N/A' }} | {{ $order->quantity_kg }} kg | ₱{{ number_format($order->total_amount, 2) }}
                </option>
            @endforeach
        </select>
        @error('order_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <!-- Order total hint -->
    <div class="col-12" id="order_hint" style="display:none;">
        <div class="p-3 rounded-3" style="background:#f0fff0;border:1px solid #c3e6cb;">
            <span class="text-muted" style="font-size:0.85rem;">Order Total:</span>
            <span class="fw-bold text-success ms-2" id="order_total_display">₱0.00</span>
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label">Amount Paid (₱) <span class="text-danger">*</span></label>
        <input type="number" name="amount_paid" id="amount_paid" step="0.01" min="0" class="form-control @error('amount_paid') is-invalid @enderror" value="{{ old('amount_paid') }}" placeholder="0.00" required>
        @error('amount_paid')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Payment Method <span class="text-danger">*</span></label>
        <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
            <option value="">Select method...</option>
            <option value="cash"          {{ old('payment_method') == 'cash'          ? 'selected':'' }}>💵 Cash</option>
            <option value="gcash"         {{ old('payment_method') == 'gcash'         ? 'selected':'' }}>📱 GCash</option>
            <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected':'' }}>🏦 Bank Transfer</option>
            <option value="check"         {{ old('payment_method') == 'check'         ? 'selected':'' }}>📋 Check</option>
        </select>
        @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Payment Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="paid"   {{ old('status','paid') == 'paid'   ? 'selected':'' }}>✅ Paid</option>
            <option value="unpaid" {{ old('status') == 'unpaid' ? 'selected':'' }}>⏳ Unpaid</option>
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="2" class="form-control" placeholder="Optional notes...">{{ old('notes') }}</textarea>
    </div>
</div>
<hr class="my-4">
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Save Payment</button>
    <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
</form>
</div></div></div></div>
@endsection

@push('scripts')
<script>
    const orderSelect = document.getElementById('order_id');
    const orderHint   = document.getElementById('order_hint');
    const totalDisplay = document.getElementById('order_total_display');
    const amountPaid  = document.getElementById('amount_paid');

    orderSelect.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const total = parseFloat(selected?.dataset?.total || 0);
        if (total > 0) {
            totalDisplay.textContent = '₱' + total.toLocaleString('en-PH', { minimumFractionDigits: 2 });
            amountPaid.value = total.toFixed(2);
            orderHint.style.display = 'block';
        } else {
            orderHint.style.display = 'none';
        }
    });
</script>
@endpush

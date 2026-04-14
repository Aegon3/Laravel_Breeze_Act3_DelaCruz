@extends('layouts.app')
@section('title', 'New Order')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">New Order</h1><p class="page-subtitle">Create a new customer order</p></div>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card"><div class="card-header"><i class="bi bi-cart-plus me-2 text-success"></i>Order Details</div>
<div class="card-body p-4">
<form method="POST" action="{{ route('orders.store') }}">@csrf
<div class="row g-3">
    <div class="col-12"><h6 class="text-muted fw-semibold mb-0" style="font-size:0.78rem;text-transform:uppercase;letter-spacing:1px;">Customer Information</h6></div>
    <div class="col-md-6">
        <label class="form-label">Customer Name <span class="text-danger">*</span></label>
        <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name') }}" placeholder="Full name" required>
        @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone Number</label>
        <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}" placeholder="09XX XXX XXXX">
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="customer_email" class="form-control" value="{{ old('customer_email') }}" placeholder="customer@email.com">
    </div>

    <div class="col-12 mt-2"><h6 class="text-muted fw-semibold mb-0" style="font-size:0.78rem;text-transform:uppercase;letter-spacing:1px;">Order Information</h6></div>
    <div class="col-md-6">
        <label class="form-label">Rice Product <span class="text-danger">*</span></label>
        <select name="rice_id" id="rice_id" class="form-select @error('rice_id') is-invalid @enderror" required>
            <option value="">Select rice...</option>
            @foreach($rices as $rice)
                <option value="{{ $rice->id }}"
                    data-price="{{ $rice->price_per_kg }}"
                    data-stock="{{ $rice->stock_quantity }}"
                    {{ old('rice_id') == $rice->id ? 'selected' : '' }}>
                    {{ $rice->name }} — ₱{{ number_format($rice->price_per_kg, 2) }}/kg (Stock: {{ $rice->stock_quantity }} kg)
                </option>
            @endforeach
        </select>
        @error('rice_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Quantity (kg) <span class="text-danger">*</span></label>
        <input type="number" name="quantity_kg" id="quantity_kg" step="0.1" min="0.1" class="form-control @error('quantity_kg') is-invalid @enderror" value="{{ old('quantity_kg') }}" placeholder="e.g. 10" required>
        @error('quantity_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <!-- Total display -->
    <div class="col-12">
        <div class="p-3 rounded-3" style="background:#f0fff0;border:1px solid #c3e6cb;">
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-success">Computed Total Amount:</span>
                <span class="fw-bold fs-4 text-success" id="total_display">₱0.00</span>
            </div>
            <small class="text-muted">Price per kg × Quantity</small>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label">Notes</label>
        <textarea name="notes" rows="2" class="form-control" placeholder="Optional notes...">{{ old('notes') }}</textarea>
    </div>
</div>
<hr class="my-4">
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Place Order</button>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
</form>
</div></div></div></div>
@endsection

@push('scripts')
<script>
    const riceSelect = document.getElementById('rice_id');
    const qtyInput   = document.getElementById('quantity_kg');
    const totalDisplay = document.getElementById('total_display');

    function computeTotal() {
        const selected = riceSelect.options[riceSelect.selectedIndex];
        const price = parseFloat(selected?.dataset?.price || 0);
        const qty   = parseFloat(qtyInput.value || 0);
        const total = price * qty;
        totalDisplay.textContent = '₱' + total.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    riceSelect.addEventListener('change', computeTotal);
    qtyInput.addEventListener('input', computeTotal);
</script>
@endpush

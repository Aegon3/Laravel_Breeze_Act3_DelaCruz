@extends('layouts.app')
@section('title', 'Edit Rice Item')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Edit Rice Item</h1><p class="page-subtitle">Updating: <strong>{{ $rice->name }}</strong></p></div>
    <a href="{{ route('rice.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back</a>
</div>
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-header"><i class="bi bi-pencil me-2 text-success"></i>Edit Rice Details</div>
<div class="card-body p-4">
<form method="POST" action="{{ route('rice.update', $rice) }}">@csrf @method('PUT')
<div class="row g-3">
    <div class="col-12">
        <label class="form-label">Rice Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $rice->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="3" class="form-control">{{ old('description', $rice->description) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Price per kg (₱) <span class="text-danger">*</span></label>
        <input type="number" name="price_per_kg" step="0.01" min="0" class="form-control @error('price_per_kg') is-invalid @enderror" value="{{ old('price_per_kg', $rice->price_per_kg) }}" required>
        @error('price_per_kg')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Stock Quantity (kg) <span class="text-danger">*</span></label>
        <input type="number" name="stock_quantity" step="0.1" min="0" class="form-control @error('stock_quantity') is-invalid @enderror" value="{{ old('stock_quantity', $rice->stock_quantity) }}" required>
        @error('stock_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select" required>
            <option value="available"   {{ old('status',$rice->status) == 'available'   ? 'selected':'' }}>Available</option>
            <option value="unavailable" {{ old('status',$rice->status) == 'unavailable' ? 'selected':'' }}>Unavailable</option>
        </select>
    </div>
</div>
<hr class="my-4">
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Update Rice Item</button>
    <a href="{{ route('rice.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
</form></div></div></div></div>
@endsection

@extends('layouts.app')
@section('title', 'Rice Menu')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Rice Menu</h1><p class="page-subtitle">Manage all rice products</p></div>
    <a href="{{ route('rice.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Rice Item</a>
</div>
<div class="card">
    <div class="card-header"><i class="bi bi-bag-fill me-2 text-success"></i>All Rice Products <span class="badge bg-secondary ms-2">{{ $rices->total() }}</span></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th class="ps-3">#</th><th>Rice Name</th><th>Description</th><th>Price/kg</th><th>Stock (kg)</th><th>Status</th><th class="text-center">Actions</th></tr></thead>
                <tbody>
                    @forelse($rices as $rice)
                    <tr>
                        <td class="ps-3 text-muted" style="font-size:0.8rem;">{{ $rice->id }}</td>
                        <td class="fw-semibold" style="font-size:0.875rem;">{{ $rice->name }}</td>
                        <td class="text-muted" style="font-size:0.82rem;">{{ Str::limit($rice->description, 45) ?? '—' }}</td>
                        <td class="fw-semibold text-success">₱{{ number_format($rice->price_per_kg, 2) }}</td>
                        <td>
                            <span class="fw-bold {{ $rice->stock_quantity < 50 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($rice->stock_quantity, 1) }}
                            </span>
                            @if($rice->stock_quantity < 50)<span class="badge bg-danger ms-1" style="font-size:0.65rem;">LOW</span>@endif
                        </td>
                        <td><span class="badge rounded-pill badge-{{ $rice->status }}">{{ ucfirst($rice->status) }}</span></td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('rice.show', $rice) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('rice.edit', $rice) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('rice.destroy', $rice) }}" onsubmit="return confirm('Delete {{ $rice->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5"><i class="bi bi-bag fs-2 d-block mb-2 opacity-25"></i>No rice products yet. <a href="{{ route('rice.create') }}">Add one</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($rices->hasPages())<div class="card-footer d-flex justify-content-end">{{ $rices->links() }}</div>@endif
</div>
@endsection

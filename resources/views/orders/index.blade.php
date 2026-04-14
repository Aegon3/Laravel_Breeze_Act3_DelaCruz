@extends('layouts.app')
@section('title', 'Orders')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Orders</h1><p class="page-subtitle">Manage all customer orders</p></div>
    <a href="{{ route('orders.create') }}" class="btn btn-primary"><i class="bi bi-cart-plus me-1"></i> New Order</a>
</div>
<div class="card">
    <div class="card-header"><i class="bi bi-cart3 me-2 text-success"></i>All Orders <span class="badge bg-secondary ms-2">{{ $orders->total() }}</span></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th class="ps-3">#</th><th>Customer</th><th>Rice</th><th>Qty (kg)</th><th>Price/kg</th><th>Total</th><th>Status</th><th>Payment</th><th class="text-center">Actions</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="ps-3 text-muted" style="font-size:0.8rem;">{{ $order->id }}</td>
                        <td>
                            <div class="fw-semibold" style="font-size:0.875rem;">{{ $order->customer_name }}</div>
                            @if($order->customer_phone)<div class="text-muted" style="font-size:0.75rem;">{{ $order->customer_phone }}</div>@endif
                        </td>
                        <td style="font-size:0.85rem;">{{ $order->rice->name ?? 'N/A' }}</td>
                        <td style="font-size:0.85rem;">{{ $order->quantity_kg }} kg</td>
                        <td style="font-size:0.85rem;">₱{{ number_format($order->price_per_kg, 2) }}</td>
                        <td class="fw-semibold text-success">₱{{ number_format($order->total_amount, 2) }}</td>
                        <td><span class="badge rounded-pill badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                        <td>
                            @if($order->payment)
                                <span class="badge rounded-pill badge-{{ $order->payment->status }}">{{ ucfirst($order->payment->status) }}</span>
                            @else
                                <a href="{{ route('payments.create') }}" class="badge rounded-pill bg-light text-dark border text-decoration-none" style="font-size:0.75rem;">+ Add</a>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                                <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Delete this order?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-5"><i class="bi bi-cart3 fs-2 d-block mb-2 opacity-25"></i>No orders yet. <a href="{{ route('orders.create') }}">Create one</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($orders->hasPages())<div class="card-footer d-flex justify-content-end">{{ $orders->links() }}</div>@endif
</div>
@endsection

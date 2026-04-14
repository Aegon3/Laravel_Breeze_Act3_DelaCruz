@extends('layouts.app')
@section('title', 'Payments')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="page-title">Payments</h1><p class="page-subtitle">View and manage all payment transactions</p></div>
    <a href="{{ route('payments.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Record Payment</a>
</div>
<div class="card">
    <div class="card-header"><i class="bi bi-cash-coin me-2 text-success"></i>Payment History <span class="badge bg-secondary ms-2">{{ $payments->total() }}</span></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th class="ps-3">#</th><th>Customer</th><th>Rice</th><th>Order Total</th><th>Amount Paid</th><th>Method</th><th>Status</th><th>Paid At</th><th class="text-center">Actions</th></tr></thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr>
                        <td class="ps-3 text-muted" style="font-size:0.8rem;">{{ $payment->id }}</td>
                        <td class="fw-semibold" style="font-size:0.875rem;">{{ $payment->order->customer_name ?? 'N/A' }}</td>
                        <td style="font-size:0.82rem;">{{ $payment->order->rice->name ?? 'N/A' }}</td>
                        <td style="font-size:0.85rem;">₱{{ number_format($payment->order->total_amount ?? 0, 2) }}</td>
                        <td class="fw-semibold text-success">₱{{ number_format($payment->amount_paid, 2) }}</td>
                        <td style="font-size:0.82rem;">{{ ucwords(str_replace('_',' ', $payment->payment_method)) }}</td>
                        <td><span class="badge rounded-pill badge-{{ $payment->status }}">{{ ucfirst($payment->status) }}</span></td>
                        <td style="font-size:0.78rem;">{{ $payment->paid_at ? $payment->paid_at->format('M d, Y') : '—' }}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-5"><i class="bi bi-cash-coin fs-2 d-block mb-2 opacity-25"></i>No payments recorded. <a href="{{ route('payments.create') }}">Record one</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($payments->hasPages())<div class="card-footer d-flex justify-content-end">{{ $payments->links() }}</div>@endif
</div>
@endsection

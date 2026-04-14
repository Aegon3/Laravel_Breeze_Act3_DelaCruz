<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['order.rice'])->latest()->paginate(10);
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $orders = Order::with('rice')
            ->whereDoesntHave('payment', fn($q) => $q->where('status', 'paid'))
            ->latest()->get();
        return view('payments.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id'       => 'required|exists:orders,id',
            'amount_paid'    => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,gcash,bank_transfer,check',
            'status'         => 'required|in:paid,unpaid',
            'notes'          => 'nullable|string',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        // Check if payment already exists
        if ($order->payment) {
            return back()->withErrors(['order_id' => 'This order already has a payment record.'])->withInput();
        }

        Payment::create([
            'order_id'       => $validated['order_id'],
            'amount_paid'    => $validated['amount_paid'],
            'payment_method' => $validated['payment_method'],
            'status'         => $validated['status'],
            'notes'          => $validated['notes'] ?? null,
            'paid_at'        => $validated['status'] === 'paid' ? now() : null,
            'user_id'        => Auth::id(),
        ]);

        // Update order status
        $order->update(['status' => $validated['status'] === 'paid' ? 'completed' : 'pending']);

        return redirect()->route('payments.index')
            ->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['order.rice', 'user']);
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'amount_paid'    => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,gcash,bank_transfer,check',
            'status'         => 'required|in:paid,unpaid',
            'notes'          => 'nullable|string',
        ]);

        $payment->update([
            'amount_paid'    => $validated['amount_paid'],
            'payment_method' => $validated['payment_method'],
            'status'         => $validated['status'],
            'notes'          => $validated['notes'] ?? null,
            'paid_at'        => $validated['status'] === 'paid' ? ($payment->paid_at ?? now()) : null,
        ]);

        // Update order status
        $payment->order->update([
            'status' => $validated['status'] === 'paid' ? 'completed' : 'pending'
        ]);

        return redirect()->route('payments.index')
            ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->order->update(['status' => 'pending']);
        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Payment record deleted.');
    }
}

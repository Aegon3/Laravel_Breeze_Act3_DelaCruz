<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Rice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['rice', 'payment'])->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $rices = Rice::where('status', 'available')->where('stock_quantity', '>', 0)->orderBy('name')->get();
        return view('orders.create', compact('rices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'  => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'rice_id'        => 'required|exists:rices,id',
            'quantity_kg'    => 'required|numeric|min:0.1',
            'notes'          => 'nullable|string',
        ]);

        $rice = Rice::findOrFail($validated['rice_id']);

        if ($validated['quantity_kg'] > $rice->stock_quantity) {
            return back()->withErrors([
                'quantity_kg' => "Insufficient stock. Available: {$rice->stock_quantity} kg."
            ])->withInput();
        }

        $totalAmount = $validated['quantity_kg'] * $rice->price_per_kg;

        Order::create([
            'customer_name'  => $validated['customer_name'],
            'customer_email' => $validated['customer_email'] ?? null,
            'customer_phone' => $validated['customer_phone'] ?? null,
            'rice_id'        => $validated['rice_id'],
            'quantity_kg'    => $validated['quantity_kg'],
            'price_per_kg'   => $rice->price_per_kg,
            'total_amount'   => $totalAmount,
            'status'         => 'pending',
            'notes'          => $validated['notes'] ?? null,
            'user_id'        => Auth::id(),
        ]);

        // Deduct stock
        $rice->decrement('stock_quantity', $validated['quantity_kg']);

        return redirect()->route('orders.index')
            ->with('success', 'Order created successfully. Total: ₱' . number_format($totalAmount, 2));
    }

    public function show(Order $order)
    {
        $order->load(['rice', 'payment', 'user']);
        return view('orders.show', compact('order'));
    }

    public function destroy(Order $order)
    {
        // Restore stock
        if ($order->rice) {
            $order->rice->increment('stock_quantity', $order->quantity_kg);
        }
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted and stock restored.');
    }
}

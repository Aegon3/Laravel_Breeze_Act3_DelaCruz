<?php

namespace App\Http\Controllers;

use App\Models\Rice;
use Illuminate\Http\Request;

class RiceController extends Controller
{
    public function index()
    {
        $rices = Rice::latest()->paginate(10);
        return view('rice.index', compact('rices'));
    }

    public function create()
    {
        return view('rice.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'price_per_kg'   => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'status'         => 'required|in:available,unavailable',
        ]);

        Rice::create($validated);

        return redirect()->route('rice.index')
            ->with('success', 'Rice product "' . $validated['name'] . '" added successfully.');
    }

    public function show(Rice $rice)
    {
        $rice->load('orders.payment');
        return view('rice.show', compact('rice'));
    }

    public function edit(Rice $rice)
    {
        return view('rice.edit', compact('rice'));
    }

    public function update(Request $request, Rice $rice)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'price_per_kg'   => 'required|numeric|min:0',
            'stock_quantity' => 'required|numeric|min:0',
            'status'         => 'required|in:available,unavailable',
        ]);

        $rice->update($validated);

        return redirect()->route('rice.index')
            ->with('success', 'Rice product "' . $rice->name . '" updated successfully.');
    }

    public function destroy(Rice $rice)
    {
        $name = $rice->name;
        $rice->delete();

        return redirect()->route('rice.index')
            ->with('success', 'Rice product "' . $name . '" deleted.');
    }
}

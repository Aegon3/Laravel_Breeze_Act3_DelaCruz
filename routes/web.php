<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    $totalRice     = \App\Models\Rice::count();
    $totalOrders   = \App\Models\Order::count();
    $totalRevenue  = \App\Models\Payment::where('status', 'paid')->sum('amount_paid');
    $pendingOrders = \App\Models\Order::where('status', 'pending')->count();
    $recentOrders  = \App\Models\Order::with(['rice', 'payment'])->latest()->limit(6)->get();
    $recentPayments = \App\Models\Payment::with('order.rice')->latest()->limit(5)->get();

    return view('dashboard', compact(
        'totalRice', 'totalOrders', 'totalRevenue',
        'pendingOrders', 'recentOrders', 'recentPayments'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('rice',     RiceController::class);
    Route::resource('orders',   OrderController::class)->except(['edit', 'update']);
    Route::resource('payments', PaymentController::class);
});

require __DIR__.'/auth.php';

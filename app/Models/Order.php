<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_email',
        'customer_phone',
        'rice_id',
        'quantity_kg',
        'price_per_kg',
        'total_amount',
        'status',
        'notes',
        'user_id',
    ];

    protected $casts = [
        'quantity_kg'  => 'decimal:2',
        'price_per_kg' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function rice()
    {
        return $this->belongsTo(Rice::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getIsPaidAttribute()
    {
        return $this->payment && $this->payment->status === 'paid';
    }
}

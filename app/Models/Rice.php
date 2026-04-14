<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rice extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price_per_kg',
        'stock_quantity',
        'status',
    ];

    protected $casts = [
        'price_per_kg'    => 'decimal:2',
        'stock_quantity'  => 'decimal:2',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getIsAvailableAttribute()
    {
        return $this->status === 'available' && $this->stock_quantity > 0;
    }
}

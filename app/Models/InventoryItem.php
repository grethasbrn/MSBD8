<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryItem extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'stock_quantity' => 'integer',
        'rental_price' => 'decimal:2',
    ];

    public function orderRentals(): HasMany
    {
        return $this->hasMany(OrderRental::class, 'item_id');
    }

    public function rentalReturns(): HasMany
    {
        return $this->hasManyThrough(
            RentalReturn::class,
            OrderRental::class,
            'item_id',
            'order_rental_id',
            'id',
            'id'
        );
    }
}

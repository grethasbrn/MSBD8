<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalReturn extends Model
{
    protected $table = 'rental_returns';

    public $timestamps = false;

    protected $fillable = [
        'order_rental_id',
        'quantity',
        'condition',
        'notes',
        'returned_by',
        'returned_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'returned_at' => 'datetime',
    ];

    public function orderRental(): BelongsTo
    {
        return $this->belongsTo(OrderRental::class, 'order_rental_id');
    }

    public function returnedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by');
    }
}

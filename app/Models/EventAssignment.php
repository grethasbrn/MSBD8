<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EventAssignment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'user_id',
        'role',
        'instrument',
        'event_date',
        'status',
        'assigned_by',
        'responded_at',
        'attended_at',
        'attendance_by',
        'created_at',
    ];

    protected $casts = [
        'event_date' => 'date:Y-m-d',
        'responded_at' => 'datetime',
        'attended_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function honorarium(): HasOne
    {
        return $this->hasOne(Honorarium::class, 'assignment_id');
    }
}

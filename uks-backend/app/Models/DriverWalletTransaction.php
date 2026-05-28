<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverWalletTransaction extends Model
{
    protected $fillable = [
        'driver_id',
        'amount',
        'type',
        'category',
        'status',
        'description',
        'reference_no',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Relationship with Driver
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}

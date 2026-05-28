<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorWalletTransaction extends Model
{
    protected $fillable = [
        'vendor_id',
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
     * Relationship with Vendor
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
}

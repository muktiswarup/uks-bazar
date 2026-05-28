<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItemDelivery extends Model
{
    protected $fillable = [
        'order_id',
        'order_item_id',
        'vendor_id',
        'driver_id',
        'distance_km',
        'delivery_fee',
        'status',
        'cancelled_by',
        'cancel_reason',
        'cancel_images',
        'cancel_video',
        'product_image',
        'assigned_at',
        'picked_at',
        'out_for_delivery_at',
        'delivered_at',
        'cancelled_at',
        'payment_status',
        'payment_reference',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'picked_at' => 'datetime',
        'out_for_delivery_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'distance_km' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'cancel_images' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }
}

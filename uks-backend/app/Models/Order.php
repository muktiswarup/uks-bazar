<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_no',
        'customer_id',
        'address_id',
        'sub_total',
        'delivery_charge',
        'discount_amount',
        'total_amount',
        'offer_id',
        'payment_method',
        'order_status',
        'driver_id',
        'type'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Customer Relation
    public function customer()
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id'
        );
    }

    // Address Relation
    public function address()
    {
        return $this->belongsTo(
            Address::class,
            'address_id'
        );
    }

    // Order Items
    public function items()
    {
        return $this->hasMany(
            OrderItem::class,
            'order_id'
        );
    }

    // Payment Relation
    public function payment()
    {
        return $this->hasOne(
            Payment::class,
            'order_id'
        );
    }

    // Driver Relation
    public function driver()
    {
        return $this->belongsTo(
            Driver::class,
            'driver_id'
        );
    }

    // Item Deliveries
    public function itemDeliveries()
    {
        return $this->hasMany(OrderItemDelivery::class, 'order_id');
    }
}

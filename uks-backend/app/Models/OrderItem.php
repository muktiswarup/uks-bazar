<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [

        'order_id',

        'grocery_id',

        'variant_id',

        'vendor_id',

        'food_item_id',

        'food_addon_id',

        'quantity',

        'price',

        'total_price',

        'is_free_item',

        'vendor_order_status',

        'profit_amount',

        'distance_km',

        'type'

    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Order
    public function order()
    {
        return $this->belongsTo(
            Order::class,
            'order_id'
        );
    }

    // Product
    public function grocery()
    {
        return $this->belongsTo(
            Grocery::class,
            'grocery_id'
        );
    }

    // Variant
    public function variant()
    {
        return $this->belongsTo(
            GroceryVariant::class,
            'variant_id'
        );
    }

    // Vendor
    public function vendor()
    {
        return $this->belongsTo(
            Vendor::class,
            'vendor_id'
        );
    }

    // Food Item
    public function foodItem()
    {
        return $this->belongsTo(FoodItem::class, 'food_item_id');
    }

    // Food Variant
    public function foodVariant()
    {
        return $this->belongsTo(FoodVariant::class, 'variant_id');
    }

    // Food Addon
    public function foodAddon()
    {
        return $this->belongsTo(FoodAddon::class, 'food_addon_id');
    }

    // Delivery info
    public function delivery()
    {
        return $this->hasOne(OrderItemDelivery::class, 'order_item_id');
    }
}

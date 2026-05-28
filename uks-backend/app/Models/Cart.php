<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'carts';

    protected $fillable = [
        'customer_id',
        'grocery_id',
        'food_item_id',
        'variant_id',
        'food_addon_id',
        'quantity',
        'price',
        'total_price',
        'type'
    ];

    /**
     * Cart → Customer
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Cart → Grocery
     */
    public function grocery()
    {
        return $this->belongsTo(Grocery::class, 'grocery_id');
    }

    /**
     * Cart → FoodItem
     */
    public function foodItem()
    {
        return $this->belongsTo(FoodItem::class, 'food_item_id');
    }

    /**
     * Cart → Grocery Variant
     */
    public function variant()
    {
        return $this->belongsTo(GroceryVariant::class, 'variant_id');
    }

    /**
     * Cart → Food Variant
     */
    public function foodVariant()
    {
        return $this->belongsTo(FoodVariant::class, 'variant_id');
    }

    /**
     * Cart → Food Addon
     */
    public function foodAddon()
    {
        return $this->belongsTo(FoodAddon::class, 'food_addon_id');
    }
}

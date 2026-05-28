<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductRating extends Model
{
    protected $table = 'product_ratings';

    protected $fillable = [
        'customer_id',
        'grocery_id',
        'food_item_id',
        'type',
        'rating',
        'review'
    ];

    /**
     * Rating → Customer
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Rating → Grocery (Ecommerce)
     */
    public function grocery()
    {
        return $this->belongsTo(Grocery::class, 'grocery_id');
    }

    /**
     * Rating → Food Item
     */
    public function foodItem()
    {
        return $this->belongsTo(FoodItem::class, 'food_item_id');
    }
}

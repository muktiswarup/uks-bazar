<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GroceryVariant extends Model
{
    use SoftDeletes;

    protected $fillable = [

        'grocery_id',
        'price',
        'mrp',
        'quantity',
        'unit',
        'available',
        'no_return',
        'is_open_box',
        'stock',
        'stockout_date'

    ];
    
    protected $appends = ['selling_price'];

    public function grocery()
    {
        return $this->belongsTo(Grocery::class,'grocery_id');
    }

    /**
     * Get price with admin profit.
     */
    public function getSellingPriceAttribute()
    {
        return $this->grocery ? $this->grocery->calculatePrice($this->price) : $this->price;
    }

    public function images()
    {
        return $this->hasMany(GroceryImage::class, 'grocery_variant_id');
    }


    public function carts()
    {
        return $this->hasMany(Cart::class, 'variant_id');
    }
}

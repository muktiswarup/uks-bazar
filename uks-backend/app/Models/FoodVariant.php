<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FoodVariant extends Model
{
    use SoftDeletes;

    protected $table = 'food_variants';

    protected $fillable = [
        'food_id',
        'price',
        'mrp',
        'quantity',
        'unit',
        'stock',
        'description',
        'available',
    ];

    protected $appends = ['selling_price'];

    protected $casts = [
        'price' => 'decimal:2',
        'mrp' => 'decimal:2',
        'available' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Variant belongs to Food
    public function food()
    {
        return $this->belongsTo(FoodItem::class, 'food_id');
    }

    /**
     * Get price with admin profit.
     */
    public function getSellingPriceAttribute()
    {
        return $this->food ? $this->food->calculatePrice($this->price) : $this->price;
    }

    // Variant has many Images
    public function images()
    {
        return $this->hasMany(FoodImage::class, 'food_variant_id');
    }

    // Get primary image
    public function firstImage()
    {
        return $this->hasOne(FoodImage::class, 'food_variant_id')->latestOfMany();
    }

    public function addons()
    {
        return $this->belongsToMany(FoodAddon::class, 'food_variant_addons','food_variant_id','food_addon_id');
    }

    protected static function booted()
    {
        static::deleting(function ($variant) {
            $variant->images()->get()->each->delete();
        });
    }
}

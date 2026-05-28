<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FoodAddon extends Model
{
    protected $table = 'food_addons';

    protected $fillable = [
        'vendor_id',
        'addon_category_id',
        'name',
        'price',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'status' => 'boolean',
        
    ];



    // Addon belongs to Vendor
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    // Addon belongs to Category
    public function category()
    {
        return $this->belongsTo(FoodAddonCategory::class, 'addon_category_id');
    }

    // Addon belongs to many Variants
    public function variants()
    {
        return $this->belongsToMany(FoodVariant::class, 'food_variant_addons', 'food_addon_id', 'food_variant_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(FoodAddonImage::class, 'food_addon_id');
    }
}

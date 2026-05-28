<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodAddonCategory extends Model
{
    protected $table = 'food_addon_categories';

    protected $fillable = [
        'vendor_id',
        'name',
        'min_select',
        'max_select',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Category belongs to Vendor
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    // Category has many Addons
    public function addons()
    {
        return $this->hasMany(FoodAddon::class, 'addon_category_id');
    }
}

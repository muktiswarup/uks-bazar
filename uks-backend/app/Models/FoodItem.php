<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FoodItem extends Model
{
    use SoftDeletes;

    protected $table = 'food_items';

    protected $fillable = [
        'food_menu_id',
        'vendor_id',
        'name',
        'description',
        'min_qty',
        'max_qty',
        'admin_profit_percent',
        'delivery_charge',
        'offer_percent',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'admin_profit_percent' => 'decimal:2',
        'offer_percent' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Food belongs to Menu
    public function menu()
    {
        return $this->belongsTo(FoodMenu::class, 'food_menu_id');
    }

    // Food belongs to Vendor
    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    // Food has many Variants
    public function variants()
    {
        return $this->hasMany(FoodVariant::class, 'food_id');
    }

    // Get only active variants
    public function activeVariants()
    {
        return $this->hasMany(FoodVariant::class, 'food_id')->where('available', 'Available');
    }

    /**
     * Calculate price with admin profit percentage.
     */
    public function calculatePrice($basePrice)
    {
        $profit = (float)($this->admin_profit_percent ?? 0);
        return $basePrice + $profit;
    }
    public function ratings()
    {
        return $this->hasMany(ProductRating::class, 'food_item_id');
    }
}

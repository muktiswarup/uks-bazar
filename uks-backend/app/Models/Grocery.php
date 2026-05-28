<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grocery extends Model
{
    use SoftDeletes;

    protected $table = 'groceries';

    protected $fillable = [
        'category_id',
        'subcategory_id',
        'product_name',
        'description',
        'min_qty',
        'max_qty',
        'vendor_id',
        'admin_profit_percent',
        'offer_percent',
        'delivery_charge',
        'open_box_allowed',
    ];

    /**
     * Get the category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(GroceryCat::class, 'category_id');
    }

    /**
     * Get the subcategory that owns the product.
     */
    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(GrocerySubcat::class, 'subcategory_id');
    }

    /**
     * Get the vendor that owns the product.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    /**
     * Get the price/size variants for this product.
     */
    public function variants(): HasMany
    {
        return $this->hasMany(GroceryVariant::class, 'grocery_id');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class, 'grocery_id');
    }

    public function ratings()
    {
        return $this->hasMany(ProductRating::class, 'grocery_id');
    }

    /**
     * Calculate price with admin profit percentage.
     */
    public function calculatePrice($basePrice)
    {
        $profit = $this->admin_profit_percent ?? 0;
        return $basePrice + $profit;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GroceryCat extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'grocery_cats';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category',
        'img',
        'meta_title',
        'meta_description',
    ];

    /**
     * Get all subcategories for this category.
     *
     * @return HasMany
     */
    public function subcategories(): HasMany
    {
        return $this->hasMany(GrocerySubcat::class, 'category_id', 'id');
    }

    /**
     * Get all products (groceries) for this category.
     *
     * @return HasMany
     */
    public function groceries(): HasMany
    {
        return $this->hasMany(Grocery::class, 'category_id', 'id');
    }

    /**
     * Get all variants for this category through groceries.
     */
    public function variants()
    {
        return $this->hasManyThrough(GroceryVariant::class, Grocery::class, 'category_id', 'grocery_id', 'id', 'id');
    }
}

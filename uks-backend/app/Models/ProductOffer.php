<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductOffer extends Model
{
    protected $table = 'product_offers';

    protected $fillable = [

        'title',

        'grocery_cat_id',

        'min_amount',

        'free_grocery_id',

        'free_variant_id',

        'free_quantity',

        'status'

    ];

    /**
     * Category Relation
     */
    public function category()
    {
        return $this->belongsTo(
            GroceryCat::class,
            'grocery_cat_id'
        );
    }

    /**
     * Free Product Relation
     */
    public function freeProduct()
    {
        return $this->belongsTo(
            Grocery::class,
            'free_grocery_id'
        );
    }

    /**
     * Free Variant Relation
     */
    public function freeVariant()
    {
        return $this->belongsTo(
            GroceryVariant::class,
            'free_variant_id'
        );
    }
}

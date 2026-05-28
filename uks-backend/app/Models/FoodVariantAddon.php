<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodVariantAddon extends Model
{
    protected $table = 'food_variant_addons';

    protected $fillable = [
        'food_variant_id',
        'food_addon_id',
    ];


    public function variant()
    {
        return $this->belongsTo(FoodVariant::class, 'food_variant_id');
    }

    public function addon()
    {
        return $this->belongsTo(FoodAddon::class, 'food_addon_id');
    }
}

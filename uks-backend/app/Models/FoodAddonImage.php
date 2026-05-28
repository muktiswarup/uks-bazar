<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodAddonImage extends Model
{
    protected $table = 'food_addon_images';

    protected $fillable = [
        'food_addon_id',
        'image',
    ];

    public function addon()
    {
        return $this->belongsTo(FoodAddon::class, 'food_addon_id');
    }
}

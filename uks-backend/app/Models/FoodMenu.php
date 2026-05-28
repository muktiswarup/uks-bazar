<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodMenu extends Model
{
    protected $table = 'food_menus';

    protected $fillable = [
        'name',
        'image',
        'status',
    ];

    public function foodItems()
    {
        return $this->hasMany(FoodItem::class, 'food_menu_id');
    }

    /**
     * Get all variants for this menu through food items.
     */
    public function variants()
    {
        return $this->hasManyThrough(FoodVariant::class, FoodItem::class, 'food_menu_id', 'food_id', 'id', 'id');
    }

}

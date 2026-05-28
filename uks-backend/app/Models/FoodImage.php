<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FoodImage extends Model
{
    protected $table = 'food_images';

    protected $fillable = [
        'food_variant_id',
        'image',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Image belongs to Variant
    public function variant()
    {
        return $this->belongsTo(FoodVariant::class, 'food_variant_id');
    }

    protected static function booted()
    {
        static::deleting(function ($foodImage) {
            // Delete the physical file from storage
            if ($foodImage->image && Storage::exists($foodImage->image)) {
                Storage::delete($foodImage->image);
            }
        });
    }
}

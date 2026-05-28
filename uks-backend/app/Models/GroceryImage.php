<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GroceryImage extends Model
{
    use SoftDeletes;

    protected $fillable=[
        'grocery_variant_id',
        'image'
    ];

    public function variant()
    {
        return $this->belongsTo(GroceryVariant::class, 'grocery_variant_id');
    }
}
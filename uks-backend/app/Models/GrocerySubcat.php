<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrocerySubcat extends Model
{
    use HasFactory;

    protected $table = 'grocery_subcats';

    protected $fillable = [
        'category_id',
        'sub_category',
        'img',
        'meta_title',
        'meta_description',
    ];

    /**
     * Get the category of this subcategory
     */
    public function category()
    {
        return $this->belongsTo(GroceryCat::class, 'category_id', 'id');
    }
}
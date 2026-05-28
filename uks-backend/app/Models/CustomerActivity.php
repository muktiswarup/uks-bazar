<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerActivity extends Model
{
    protected $fillable = [
        'customer_id',
        'session_id',
        'grocery_id',
        'category_id',
        'subcategory_id',
        'activity_type',
        'score'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function grocery()
    {
        return $this->belongsTo(Grocery::class);
    }

    public function category()
    {
        return $this->belongsTo(GroceryCat::class, 'category_id');
    }
}

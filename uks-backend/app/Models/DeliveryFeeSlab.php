<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryFeeSlab extends Model
{
    protected $table = 'delivery_fee_slabs';

    protected $fillable = [
        'category',
        'min_distance_km',
        'max_distance_km',
        'fee_amount',
        'status',
    ];
}

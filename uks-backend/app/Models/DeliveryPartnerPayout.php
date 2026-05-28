<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryPartnerPayout extends Model
{
    protected $table = 'delivery_partner_payouts';

    protected $fillable = [
        'category',
        'base_distance_km',
        'base_payout',
        'per_km_extra',
        'status',
    ];
}

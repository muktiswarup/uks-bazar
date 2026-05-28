<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [

        'customer_id',

        'full_name',

        'phone',

        'street_address',

        'city',

        'state',

        'zip_code',

        'address_type',

        'is_default',
        'latitude',
        'longitude'

    ];

    /**
     * Customer Relationship
     */
    public function customer()
    {
        return $this->belongsTo(
            Customer::class,
            'customer_id'
        );
    }
}

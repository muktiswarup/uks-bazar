<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Driver extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'drivers';

    protected $fillable = [

        'name',
        'contact',
        'mail',
        'address',

        'bank',
        'ifsc',

        'gender',

        'aadhar_image',
        'pan_image',
        'dl_image',

        'password',
        'otp',

        'status',

        'state',
        'district',
        'pincode',
        'latitude',
        'longitude'

    ];

    protected $hidden = [

        'password',
        'remember_token',

    ];

    /**
     * If using 'mail' instead of 'email'
     */
    public function username()
    {
        return 'contact';
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function itemDeliveries()
    {
        return $this->hasMany(OrderItemDelivery::class, 'driver_id');
    }
}
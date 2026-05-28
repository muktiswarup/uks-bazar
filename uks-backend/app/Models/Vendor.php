<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Vendor extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'vendors';

    protected $fillable = [
        'category',
        'name',
        'contact',
        'mail',
        'shop',
        'address',
        'gst',
        'bank',
        'ifsc',
        'gender',
        'aadhar_image',
        'pan_image',
        'license_image',
        'gst_doc',
        'password',
        'otp',
        'otp_expire_at',
        'status',
        'state',
        'district',
        'pincode',
        'available',
        'latitude',
        'longitude',
        'country',
        'wallet_balance',
        'can_assign_driver',
    ];

    protected $casts = [
        'wallet_balance' => 'decimal:2',
        'can_assign_driver' => 'boolean',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Login using mobile number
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
        return $this->hasMany(OrderItemDelivery::class, 'vendor_id');
    }

    public function groceries()
    {
        return $this->hasMany(Grocery::class, 'vendor_id');
    }

    public function foodItems()
    {
        return $this->hasMany(FoodItem::class, 'vendor_id');
    }
}
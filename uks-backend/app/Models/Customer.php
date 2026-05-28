<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasApiTokens;

    protected $table = 'customer';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'city',
        'state',
        'pin',
        'otp',
        'otp_expire_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'otp_expire_at' => 'datetime',
    ];

    public function carts()
    {
        return $this->hasMany(Cart::class, 'customer_id');
    }
    public function ratings()
    {
        return $this->hasMany(ProductRating::class, 'customer_id');
    }
    public function addresses()
    {
        return $this->hasMany(Address::class,'customer_id');
    }
}

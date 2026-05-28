<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [

        'order_id',

        'payment_method',

        'payment_status',

        'razorpay_order_id',

        'razorpay_payment_id',

        'razorpay_signature',

        'transaction_id',

        'payment_gateway',

        'amount',

        'payment_response',

        'paid_at'

    ];

    protected $casts = [

        'payment_response' => 'array',

        'paid_at' => 'datetime'

    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Order
    public function order()
    {
        return $this->belongsTo(
            Order::class,
            'order_id'
        );
    }
}

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pincode extends Model
{
    protected $fillable = [
        'pincode',
        'area_name',
        'is_serviceable'
    ];

    protected $casts = [
        'is_serviceable' => 'boolean',
    ];
}
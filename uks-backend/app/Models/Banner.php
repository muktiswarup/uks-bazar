<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image',
        'banner_type',
        'button_text',
        'button_link',
        'status'
    ];

    protected $dates = [
        'deleted_at'
    ];

    public function getBannerTypeLabelAttribute()
    {
        switch($this->banner_type){

            case 1:
                return 'Product Banner';

            case 2:
                return 'Restaurant Banner';

            case 3:
                return 'Product Offer Banner';

            case 4:
                return 'Restaurant Offer Banner';

            default:
                return '-';
        }
    }
}

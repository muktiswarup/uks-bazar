<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'page_name',
        'slug',
        'page_description',
        'image',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'status'
    ];
}
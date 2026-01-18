<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'features',
        'button_label',
        'button_link',
        'button_variant',
        'highlight'
    ];

    protected $casts = [
        'features' => 'array',
        'highlight' => 'boolean',
    ];
}

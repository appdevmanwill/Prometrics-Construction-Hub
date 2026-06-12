<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = [
        'name',
        'type',
        'category',
        'quantity',
        'unit',
        'price_per_day',
        'purchase_price',
        'status',
        'description',
        'image_path',
    ];
}

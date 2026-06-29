<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
      protected $fillable = [

        'name',
        'phone',
        'address',
        'product_id',
        'product_name',
        'product_image',
        'price',

    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'details',
        'price',
        'image',
    ];

    // Product belongs to one Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
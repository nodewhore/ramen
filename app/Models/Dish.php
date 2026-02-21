<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dish extends Model
{
protected $fillable = [
    'category_id',
    'sort',
    'name',
    'name_cn',
    'slug',
    'description',
    'image',

    'size_small',
    'price_small',
    'size_big',
    'price_big',

    'is_spicy',
    'is_vegan',
];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
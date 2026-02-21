<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'name_cn',
        'sort',
    ];

    public function dishes()
    {
        return $this->hasMany(\App\Models\Dish::class);
    }
}
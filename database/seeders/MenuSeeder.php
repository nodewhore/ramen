<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Dish;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $broth = Category::create([
            'slug' => 'broth',
            'name' => 'Рамэны с бульоном',
            'name_cn' => '汤面',
            'sort' => 1,
        ]);

        Dish::create([
            'category_id' => $broth->id,
            'slug' => 'lan-zhou',
            'name' => 'Лан чжоу Рамэн',
            'name_cn' => '兰州拉面',
            'description' => 'Классический китайский рамэн на насыщенном говяжьем бульоне...',
            'image' => 'images/dishes/classic__R.png',
            'size_small' => '600 ml',
            'price_small' => 470,
            'size_big' => '900 ml',
            'price_big' => 570,
            'sort' => 1,
        ]);
    }
}

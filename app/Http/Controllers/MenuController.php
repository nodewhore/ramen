<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Dish;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->orderBy('sort')
            ->with(['dishes' => fn($q) => $q->orderBy('sort')])
            ->get();

        return view('menu.index', compact('categories'));
    }

    public function dish(string $slug)
    {
        $dish = Dish::query()->where('slug', $slug)->firstOrFail();
        return view('dish.show', compact('dish'));
    }
}

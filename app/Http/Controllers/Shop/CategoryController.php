<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Category $category, Request $request)
    {
        abort_unless($category->is_active, 404);

        $query = $category->activeProducts()->with('images');

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc' => $query->orderBy('base_price'),
                'price_desc' => $query->orderByDesc('base_price'),
                default => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)->orderBy('position')->get();

        return view('shop.category', compact('category', 'products', 'categories'));
    }
}
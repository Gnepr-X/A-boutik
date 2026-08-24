<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'images' => fn ($q) => $q->orderBy('position'), 'activeVariants']);

        $sizes = $product->activeVariants->pluck('size')->filter()->unique()->values();
        $colors = $product->activeVariants->pluck('color')->filter()->unique()->values();

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with('images')
            ->take(4)
            ->get();

        $categories = \App\Models\Category::where('is_active', true)->orderBy('position')->get();

        return view('shop.product', compact('product', 'sizes', 'colors', 'relatedProducts', 'categories'));
    }
}
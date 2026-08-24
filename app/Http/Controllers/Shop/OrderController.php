<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;

class OrderController extends Controller
{
    public function confirmation(Order $order)
    {
        $order->load('items');
        $categories = Category::where('is_active', true)->orderBy('position')->get();

        return view('shop.order-confirmation', compact('order', 'categories'));
    }
}
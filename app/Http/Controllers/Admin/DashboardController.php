<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_validation' => Order::where('status', 'awaiting_validation')->count(),
            'confirmed_orders' => Order::where('status', 'confirmed')->count(),
            'revenue_confirmed' => Order::whereIn('status', ['confirmed', 'shipped', 'delivered'])->sum('total_amount'),
            'products_count' => Product::where('is_active', true)->count(),
            'low_stock_products' => Product::where('is_active', true)
                ->where('has_variants', false)
                ->where('stock', '<=', 5)
                ->count(),
        ];

        $recentOrders = Order::latest()->take(8)->get();

        $ordersByStatus = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $lowStockProducts = Product::where('is_active', true)
            ->where('has_variants', false)
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'ordersByStatus', 'lowStockProducts'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADMIN DASHBOARD
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        $productsCount   = Product::count();
        $categoriesCount = Category::count();
        $ordersCount     = Order::count();
        $usersCount      = User::count();

        // Latest products for dashboard UI
        $products = Product::latest()->take(6)->get();

        // Revenue (safe check)
        $revenue = Order::where('payment_status', 'paid')->sum('total');

        return view('admin.dashboard', compact(
            'productsCount',
            'categoriesCount',
            'ordersCount',
            'usersCount',
            'products',
            'revenue'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | PRODUCTS LIST
    |--------------------------------------------------------------------------
    */
    public function products()
    {
        $products = Product::with('category')
            ->latest()
            ->get();

        return view('admin.products', compact('products'));
    }
}
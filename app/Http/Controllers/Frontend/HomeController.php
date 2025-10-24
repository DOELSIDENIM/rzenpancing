<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::active()->get();
        $featuredProducts = Product::with(['category', 'primaryImage'])
            ->active()
            ->featured()
            ->take(6)
            ->get();

        return view('layout.frontend.home', compact('categories', 'featuredProducts'));
    }
}
<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function show($slug)
    {
        $category = Category::where('slug', $slug)
            ->with(['products' => function($query) {
                $query->active()->with('primaryImage');
            }])
            ->firstOrFail();

        return view('layout.frontend.category', compact('category'));
    }
}
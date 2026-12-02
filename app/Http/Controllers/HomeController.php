<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::with('variants')
            ->active()
            ->orderBy('id')
            ->take(6)
            ->get();

        return view('home', compact('featured'));
    }
}

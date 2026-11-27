<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::with('variants')
            ->where('is_active', true)
            ->orderBy('id')
            ->take(6)
            ->get();

        return view('home', compact('featured'));
    }
}

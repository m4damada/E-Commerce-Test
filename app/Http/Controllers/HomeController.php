<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\Category;


class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('status', 'active')->latest()->get();
        $products = Product::where('status', 'active')->latest()->get();
        $featuredCategories = Category::where('is_featured', true)->get();

        return view('welcome', compact('products', 'sliders', 'featuredCategories'));
    }

    public function show(Product $product)
    {
        return view('product-detail', compact('product'));
    }
    
}
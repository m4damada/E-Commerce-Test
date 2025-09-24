<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query');

        if (!$query) {
            return redirect()->route('home');
        }
        $products = Product::where('status', 'active')
                            ->where('name', 'LIKE', "%{$query}%")
                            ->paginate(12);
        $sellers = User::where('role', 'seller')
                        ->where('name', 'LIKE', "%{$query}%")
                        ->get();
        return view('search-results', compact('products', 'sellers', 'query'));
    }
}
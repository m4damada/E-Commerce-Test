<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class SellerPageController extends Controller
{
    public function show(User $user, Request $request)
    {
        if ($user->role !== 'seller' && $user->role !== 'admin') {
            abort(404);
        }
        $query = $user->products();

        switch ($request->get('sort')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'sales_desc':
                $query->withCount('orderItems')->orderBy('order_items_count', 'desc');
                break;
            default:
                $query->latest();
        }
        $products = $query->paginate(12);
        return view('seller-store', compact('user', 'products'));
    }

    public function create(){
        $user = auth()->user();
        return view('seller.create', compact('user'));
    }
}
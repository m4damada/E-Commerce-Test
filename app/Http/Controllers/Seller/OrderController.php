<?php
namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $sellerId = Auth::id();
        $orders = Order::whereHas('orderItems.product', function ($query) use ($sellerId) {
            $query->where('user_id', $sellerId);
        })->latest()->paginate(15);

        return view('seller.orders.index', compact('orders'));
    }
}
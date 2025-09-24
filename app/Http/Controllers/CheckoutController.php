<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product; // Pastikan model Product di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        if (Cart::session($userId)->isEmpty()) {
            return redirect()->route('home')->with('error', 'Keranjang Anda kosong!');
        }
        $cartItems = Cart::session($userId)->getContent();
        return view('checkout', compact('cartItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
        ]);

        $userId = Auth::id();
        $cartItems = Cart::session($userId)->getContent();

        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('error', 'Keranjang Anda kosong!');
        }

        // Mulai Database Transaction
        DB::beginTransaction();

        try {
            // 1. Buat Pesanan (Order)
            $order = Order::create([
                'user_id' => Auth::check() ? $userId : null,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'total_amount' => Cart::session($userId)->getTotal(),
                'status' => 'pending',
            ]);

            // 2. Loop setiap item di keranjang untuk disimpan dan kurangi stok
            foreach ($cartItems as $item) {
                // Buat Order Item
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->id,
                    'product_name' => $item->name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                ]);

                // Kurangi stok produk
                $product = Product::find($item->id);
                if ($product) {
                    // Cek sekali lagi apakah stok masih mencukupi
                    if ($product->stock < $item->quantity) {
                        // Jika stok tidak cukup, batalkan transaksi
                        throw new \Exception('Stok untuk produk ' . $product->name . ' tidak mencukupi.');
                    }
                    $product->decrement('stock', $item->quantity);
                }
            }

            // 3. Jika semua berhasil, konfirmasi transaksi
            DB::commit();

            // 4. Kosongkan keranjang belanja
            Cart::session($userId)->clear();

            // 5. Redirect ke halaman sukses
            return redirect()->route('checkout.success');

        } catch (\Exception $e) {
            // Jika terjadi error, batalkan semua query database
            DB::rollBack();
            // Redirect kembali dengan pesan error
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pesanan Anda: ' . $e->getMessage())->withInput();
        }
    }
}
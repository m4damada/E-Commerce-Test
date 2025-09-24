<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class CartController extends Controller
{
    /**
     * Menampilkan isi keranjang belanja.
     */
    public function index()
    {
        $userId = Auth::id();
        $cartItems = Cart::session($userId)->getContent();

        // Mengurutkan item berdasarkan kapan ditambahkan
        $cartItems = $cartItems->sortBy(function ($item) {
            return $item->attributes->get('added_at');
        });

        return view('cart', compact('cartItems'));
    }

    /**
     * Menambahkan produk ke keranjang.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $userId = Auth::id();

        // Cek stok produk
        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        Cart::session($userId)->add([
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $request->quantity,
            'attributes' => [
                'image' => $product->image,
                'added_at' => now(), // Tambahkan timestamp untuk sorting
            ],
            'associatedModel' => $product
        ]);

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Memperbarui jumlah item di keranjang.
     */
    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $userId = Auth::id();
        $item = Cart::session($userId)->get($itemId);

        // Cek stok sebelum update
        if ($item->associatedModel->stock < $request->quantity) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        Cart::session($userId)->update($itemId, [
            'quantity' => [
                'relative' => false,
                'value' => $request->quantity
            ],
        ]);

        return redirect()->route('cart.index')->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    /**
     * Menghapus item dari keranjang.
     */
    public function destroy($itemId)
    {
        $userId = Auth::id();
        Cart::session($userId)->remove($itemId);

        return redirect()->route('cart.index')->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
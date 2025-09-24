@extends('layouts.store')

@section('title', 'Keranjang Belanja')

@section('content')
    <h1 class="text-3xl font-bold mb-6 text-gray-800 dark:text-gray-200">Cart</h1>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif
    
    @if (Cart::isEmpty())
        <p class="text-gray-600 dark:text-gray-400">Keranjang belanja Anda masih kosong.</p>
    @else
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b dark:border-gray-700">
                            <th class="text-left p-4 text-gray-600 dark:text-gray-300">Produk</th>
                            <th class="text-left p-4 text-gray-600 dark:text-gray-300">Harga</th>
                            <th class="text-left p-4 text-gray-600 dark:text-gray-300">Jumlah</th>
                            <th class="text-right p-4 text-gray-600 dark:text-gray-300">Subtotal</th>
                            <th class="text-center p-4 text-gray-600 dark:text-gray-300">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cartItems as $item)
                            <tr class="border-b dark:border-gray-700">
                                <td class="p-4 flex items-center text-gray-900 dark:text-gray-200">
                                    <img src="{{ asset('storage/' . $item->attributes->image) }}" class="w-20 h-20 object-cover rounded mr-4">
                                    <span>{{ $item->name }}</span>
                                </td>
                                <td class="p-4 text-gray-900 dark:text-gray-200">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="p-4">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-20 border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded shadow-sm">
                                        <button type="submit" class="text-indigo-600 dark:text-indigo-400 hover:underline ml-2">Update</button>
                                    </form>
                                </td>
                                <td class="p-4 text-right text-gray-900 dark:text-gray-200">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                <td class="p-4 text-center">
                                    <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 dark:text-red-400 hover:underline" onclick="return confirm('Yakin ingin menghapus item ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 text-right">
                <p class="text-2xl font-bold text-gray-800 dark:text-gray-200">Total: <span class="text-indigo-600 dark:text-indigo-400">Rp {{ number_format(Cart::getTotal(), 0, ',', '.') }}</span></p>
                <a href="{{ route('checkout.index') }}" class="mt-4 inline-block bg-green-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-600 transition-colors duration-300">
                    Lanjut ke Checkout
                </a>
            </div>
        </div>
    @endif
@endsection
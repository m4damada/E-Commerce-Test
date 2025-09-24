@extends('layouts.store')

@section('title', 'Checkout')

@section('content')
    <h1 class="text-3xl font-bold mb-6 text-gray-800 dark:text-gray-200">Checkout</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <div>
            <h2 class="text-xl font-semibold mb-4">Informasi Pengiriman</h2>
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                <form action="{{ route('checkout.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                        <input type="text" name="customer_name" id="customer_name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600">
                    </div>
                    <div>
                        <label for="customer_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <input type="email" name="customer_email" id="customer_email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600">
                    </div>
                    <div>
                        <label for="customer_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Telepon</label>
                        <input type="text" name="customer_phone" id="customer_phone" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600">
                    </div>
                    <div>
                        <label for="customer_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat Lengkap</label>
                        <textarea name="customer_address" id="customer_address" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm dark:bg-gray-700 dark:border-gray-600"></textarea>
                    </div>
                    <button type="submit" class="w-full mt-6 bg-green-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-600">
                        Buat Pesanan
                    </button>
                </form>
            </div>
        </div>

        <div>
            <h2 class="text-xl font-semibold mb-4">Ringkasan Pesanan</h2>
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                @foreach($cartItems as $item)
                <div class="flex justify-between items-center mb-4">
                    <div class="flex items-center">
                        <img src="{{ asset('storage/' . $item->attributes->image) }}" class="w-16 h-16 rounded object-cover mr-4">
                        <div>
                            <p class="font-semibold">{{ $item->name }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">x {{ $item->quantity }}</p>
                        </div>
                    </div>
                    <p class="font-semibold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                </div>
                @endforeach
                <div class="border-t dark:border-gray-700 mt-4 pt-4">
                    <div class="flex justify-between font-bold text-xl">
                        <span>Total</span>
                        <span>Rp {{ number_format(Cart::getTotal(), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.store')

@section('title', $product->name . ' - Premio Store')

@section('content')
    <a href="{{ route('home') }}" class="text-indigo-600 hover:underline mb-6 inline-block">&larr; Kembali ke Toko</a>
    
    <div class="bg-white rounded-lg shadow-md p-8 md:flex">
        <div class="md:w-1/2">
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full rounded-lg object-cover">
        </div>
        <div class="md:w-1/2 md:pl-10 mt-6 md:mt-0">
            <h1 class="text-4xl font-bold text-gray-900">{{ $product->name }}</h1>
            <p class="text-3xl font-bold text-indigo-600 my-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

            <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                Dijual oleh: 
                <a href="{{ route('seller.store', $product->seller->name) }}"  class="font-semibold text-indigo-600 hover:text-indigo-800">
                    {{ $product->seller->name }}
                </a>
            </div>
            
            <div class="text-gray-700 leading-relaxed mb-6">
                {!! nl2br(e($product->description)) !!}
            </div>
            
            <p class="text-md text-gray-600 mb-6">Stok Tersedia: <span class="font-bold">{{ $product->stock }}</span></p>

            <form action="{{ route('cart.store') }}" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <div class="flex items-center space-x-4 mb-6">
                <label for="quantity" class="text-md text-gray-600">Jumlah:</label>
                <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 border-gray-300 rounded-md shadow-sm">
            </div>
            <button type="submit" class="w-full bg-green-500 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-600 transition-colors duration-300">
                + Tambah ke Keranjang
            </button>
        </form>
        </div>
    </div>
@endsection
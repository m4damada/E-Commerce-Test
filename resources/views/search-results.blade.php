@extends('layouts.store')

@section('title', 'Hasil Pencarian untuk "' . $query . '"')

@section('content')
    <header class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-200">Hasil Pencarian untuk: <span class="text-indigo-600">"{{ $query }}"</span></h1>
    </header>

    @if($sellers->isNotEmpty())
        <section class="mb-12">
            <h2 class="text-2xl font-semibold mb-4 text-gray-700 dark:text-gray-300">Toko Ditemukan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($sellers as $seller)
                    <a href="{{ route('seller.store', $seller->name) }}" class="block bg-white dark:bg-gray-800 p-4 rounded-lg shadow-md hover:shadow-xl transition-shadow">
                        <p class="font-bold text-lg text-gray-900 dark:text-gray-100">{{ $seller->name }}</p>
                        <span class="text-sm text-indigo-500">Kunjungi Toko</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section>
        <h2 class="text-2xl font-semibold mb-4 text-gray-700 dark:text-gray-300">Produk Ditemukan</h2>
        @if($products->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($products as $product)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden transform hover:scale-105 transition-transform duration-300 group">
                        <a href="{{ route('products.show', $product->slug) }}">
                            <div class="overflow-hidden">
                                 <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-300">
                            </div>
                            <div class="p-6">
                                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $product->name }}</h2>
                                <p class="text-lg font-bold text-indigo-600 mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                <span class="text-sm text-gray-500 dark:text-gray-400">{{ $product->stock }} stok tersedia</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $products->appends(request()->query())->links() }}
            </div>
        @else
            <p class="text-gray-500">Tidak ada produk yang cocok dengan pencarian Anda.</p>
        @endif
    </section>

@endsection
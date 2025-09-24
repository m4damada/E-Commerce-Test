@extends('layouts.store')

@section('title', 'Toko ' . $user->name)

@section('content')
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-8 text-center">
        <h1 class="text-4xl font-bold text-gray-800 dark:text-gray-200">Toko {{ $user->name }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Menampilkan semua produk dari {{ $user->name }}</p>
    </div>

    <div class="mb-6 flex justify-end">
        <form action="{{ route('seller.store', $user->name) }}" method="GET">
            <select name="sort" class="border-gray-300 rounded-md shadow-sm" onchange="this.form.submit()">
                <option value="latest" @selected(request('sort') == 'latest')>Terbaru</option>
                <option value="sales_desc" @selected(request('sort') == 'sales_desc')>Terlaris</option>
                <option value="price_asc" @selected(request('sort') == 'price_asc')>Harga Terendah</option>
                <option value="price_desc" @selected(request('sort') == 'price_desc')>Harga Tertinggi</option>
            </select>
        </form>
    </div>

    <main>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse ($products as $product)
                {{-- Kita bisa reuse komponen card product jika ada, atau paste kode card di sini --}}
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
            @empty
                <p class="text-center col-span-4 text-gray-500">Penjual ini belum memiliki produk.</p>
            @endforelse
        </div>
        <div class="mt-8">
            {{ $products->appends(request()->query())->links() }}
        </div>
    </main>
@endsection
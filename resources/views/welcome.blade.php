@extends('layouts.store')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8">

    @if($sliders->isNotEmpty())
        <section class="splide mb-12 md:mb-16 shadow-lg rounded-lg overflow-hidden" aria-label="Banner Slider">
            <div class="splide__track">
                <ul class="splide__list">
                    @foreach($sliders as $slider)
                    <li class="splide__slide">
                        <a href="{{ $slider->link_url ?? '#' }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ asset('storage/' . $slider->image) }}" alt="{{ $slider->title }}" class="w-full h-full object-cover">
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if($featuredCategories->isNotEmpty())
        <section class="mb-12 md:mb-16">
    <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-6 text-center">Jelajahi Kategori</h2>

    <div class="flex lg:flex-wrap lg:justify-center overflow-x-auto lg:overflow-visible pb-4 -mx-4 px-4 lg:mx-0 lg:px-0 space-x-4 lg:space-x-0 lg:gap-x-8 lg:gap-y-6">
        @foreach($featuredCategories as $category)
            <a href="#" class="text-center group flex-shrink-0 lg:flex-shrink">
                <div class="w-24 h-24 lg:w-32 lg:h-32 rounded-full overflow-hidden shadow-md transform group-hover:scale-110 transition-transform duration-300 border-2 border-transparent group-hover:border-indigo-500">
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                            <span class="text-xs text-gray-600 text-center">{{ $category->name }}</span>
                        </div>
                    @endif
                </div>
                <span class="mt-3 block text-sm font-semibold text-gray-700 dark:text-gray-300 group-hover:text-indigo-600">{{ $category->name }}</span>
            </a>
        @endforeach
    </div>
</section>
    @endif

    <section>
        <header class="text-left mb-6">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Produk Untukmu</h2>
            <p class="text-md text-gray-600 dark:text-gray-400 mt-1">Temukan produk kualitas terbaik pilihan kami.</p>
        </header>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
            @forelse ($products as $product)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden border border-gray-200 dark:border-gray-700 group">
                    <a href="{{ route('products.show', $product->slug) }}">
                        <div class="overflow-hidden h-40 sm:h-52">
                             <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                    </a>
                    <div class="p-4">
                        <a href="{{ route('products.show', $product->slug) }}">
                             <h3 class="text-md font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $product->name }}</h3>
                        </a>
                        <div class="mt-3 flex justify-between items-center">
                            <p class="text-lg font-bold text-indigo-600">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                         <div class="mt-1">
                            <span class="text-xs text-gray-500 dark:text-gray-400">Stok: {{ $product->stock }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center col-span-full text-gray-500 py-12">Belum ada produk untuk ditampilkan.</p>
            @endforelse
        </div>
    </section>

</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (document.querySelector('.splide')) {
            new Splide('.splide', {
                type        : 'loop',
                perPage     : 1,
                autoplay    : true,
                interval    : 5000,
                arrows      : false,
                pagination  : true,
                pauseOnHover: true,
                breakpoints: {
                    640: {
                        heightRatio: 0.5,
                    },
                    2000: {
                        heightRatio: 0.35,
                    }
                }
            }).mount();
        }
    });
</script>
@endsection
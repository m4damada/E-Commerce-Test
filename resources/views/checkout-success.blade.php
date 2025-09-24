@extends('layouts.store')

@section('title', 'Pesanan Berhasil')

@section('content')
    <div class="text-center py-12">
        <svg class="w-24 h-24 mx-auto text-green-500" color="green" width="50px" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <h1 class="text-4xl font-bold mt-4 text-gray-800 dark:text-gray-200">Terima Kasih!</h1>
        <p class="text-lg mt-2 text-gray-600 dark:text-gray-400">Pesanan Anda telah berhasil dibuat.</p>
        <p class="mt-1 text-gray-500">Kami akan segera memproses pesanan Anda.</p>
        <a href="{{ route('home') }}" class="mt-8 inline-block bg-indigo-600 text-white font-bold py-3 px-8 rounded-lg hover:bg-indigo-700">
            Kembali ke Toko
        </a>
    </div>
@endsection
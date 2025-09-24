{{-- ... --}}
<h1>Selamat Datang di Dashboard Admin, {{ auth()->user()->name }}!</h1>
<p>Di sini Anda bisa mengelola produk, kategori, dan merek.</p>
<hr>
<a href="{{ route('admin.categories.index') }}">Kelola Kategori</a>
{{-- Nanti tambah link untuk kelola merek dan produk di sini --}}
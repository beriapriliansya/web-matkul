@extends('layouts.app')

@section('content')
    {{-- Container Utama --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Alert Sukses --}}
        @if (session('success'))
            <div class="mb-8 bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg flex justify-between items-center shadow-sm">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <a href="{{ route('cart.index') }}" class="text-sm font-bold underline hover:text-green-900">Lihat Keranjang &rarr;</a>
            </div>
        @endif

        {{-- Judul Halaman --}}
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold text-neutral-800">Menu Kami</h1>
            <p class="text-neutral-500 mt-2">Nikmati berbagai pilihan kopi dan makanan terbaik.</p>
        </div>

        {{-- Loop Kategori --}}
        @foreach ($categories as $category)
            @if ($category->products->count() > 0)
                <div class="mb-12">
                    <h2 class="text-2xl font-bold text-amber-800 mb-6 border-b border-neutral-200 pb-2">
                        {{ $category->name }}
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                        @foreach ($category->products as $product)
                            {{-- Card Container --}}
                            <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition border border-neutral-100 overflow-hidden flex flex-col h-full">

                                {{-- GAMBAR (Safe Mode: Pakai asset storage) --}}
                                <div class="relative h-48 w-full bg-neutral-100 overflow-hidden group">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                             alt="{{ $product->name }}">
                                    @else
                                        <div class="flex items-center justify-center h-full text-neutral-400 bg-neutral-200">
                                            <span class="text-xs">No Image</span>
                                        </div>
                                    @endif

                                    {{-- Badge Harga --}}
                                    <span class="absolute top-2 right-2 bg-black text-white text-xs font-bold px-2 py-1 rounded shadow">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                </div>

                                {{-- KONTEN TEKS & TOMBOL --}}
                                <div class="p-4 flex flex-col flex-grow">
                                    <h3 class="font-bold text-neutral-800 text-lg mb-1">{{ $product->name }}</h3>

                                    {{-- Deskripsi (Dipakai Str::limit biar gak ngerusak layout) --}}
                                    <p class="text-sm text-neutral-500 mb-4 h-10 overflow-hidden">
                                        {{ \Illuminate\Support\Str::limit($product->description, 50) }}
                                    </p>

                                    {{-- TOMBOL AKSI (Warna dikembalikan ke Hitam & Amber biar pasti muncul) --}}
                                    <div class="flex flex-col gap-2 mt-auto">
                                        <a href="{{ route('product.show', $product->id) }}"
                                           class="w-full block bg-amber-600 text-white py-2 rounded-lg text-center text-sm font-bold hover:bg-amber-700 transition">
                                            Lihat Detail
                                        </a>

                                        <a href="{{ route('cart.add', $product->id) }}"
                                           class="w-full block bg-black text-white py-2 rounded-lg text-center text-sm font-bold hover:bg-neutral-800 transition">
                                            + Keranjang
                                        </a>
                                    </div>
                                </div>

                            </div>
                        @endforeach

                    </div>
                </div>
            @endif
        @endforeach

    </div>
@endsection

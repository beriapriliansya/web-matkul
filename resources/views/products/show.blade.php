@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start mb-20">

            {{-- BAGIAN GAMBAR --}}
            <div class="w-full">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         class="w-full h-[500px] object-cover rounded-3xl shadow-lg border border-neutral-100"
                         alt="{{ $product->name }}">
                @else
                    <div class="w-full h-[500px] bg-neutral-100 rounded-3xl shadow-inner flex items-center justify-center text-neutral-400 border border-neutral-200">
                        <span class="text-lg font-medium">No Image Available</span>
                    </div>
                @endif
            </div>

            {{-- BAGIAN DETAIL TEXT --}}
            <div class="flex flex-col h-full justify-center">
                {{-- Kategori & Rating Kecil di Atas --}}
                <div class="flex items-center gap-2 mb-4 text-sm text-neutral-500">
                    <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full font-bold text-xs uppercase tracking-wide">
                        {{ $product->category->name ?? 'Menu' }}
                    </span>
                    <span class="flex items-center text-yellow-500">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                        <span class="ml-1 text-neutral-600 font-medium">4.8 (Ulasan)</span>
                    </span>
                </div>

                <h1 class="text-4xl md:text-5xl font-extrabold mb-4 text-neutral-900 tracking-tight leading-tight">
                    {{ $product->name }}
                </h1>

                <p class="text-neutral-600 text-lg mb-8 leading-relaxed">
                    {{ $product->description }}
                </p>

                {{-- Harga --}}
                <div class="mb-8">
                    <p class="text-sm text-neutral-400 font-medium mb-1">Harga Satuan</p>
                    <span class="text-4xl font-bold text-amber-700">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                </div>

                {{-- AREA TOMBOL (YANG DIRAPIHKAN) --}}
                <div class="flex flex-col sm:flex-row gap-4 w-full">
                    {{-- Tombol Tambah Keranjang (Hitam Pekat - Teks Putih) --}}
                   {{-- Tombol Tambah Keranjang: Hitam -> Hover Amber --}}
                    <a href="{{ route('cart.add', $product->id) }}"
                        class="flex-1 bg-black text-white h-14 rounded-lg font-bold text-lg hover:bg-amber-700 transition-all duration-300 flex items-center justify-center shadow-lg hover:shadow-xl hover:-translate-y-1">
                        + Tambah Keranjang
                    </a>

                    {{-- Tombol Kembali (Putih - Border Abu - Teks Hitam) --}}
                    <a href="{{ route('menu.index') }}"
                        class="flex-1 bg-white border-2 border-neutral-200 text-neutral-700 h-14 rounded-xl font-bold text-lg hover:bg-neutral-50 hover:border-neutral-300 transition-all duration-300 flex items-center justify-center">
                        Kembali
                    </a>
                </div>

                {{-- Notifikasi Sukses (Muncul di Bawah Tombol) --}}
                @if (session('success'))
                    <div class="mt-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl flex items-center gap-3 animate-fade-in-up">
                        <div class="bg-green-100 p-2 rounded-full text-green-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <span class="font-bold">Berhasil!</span> {{ session('success') }}
                            <a href="{{ route('cart.index') }}" class="underline font-bold hover:text-green-900 ml-1">Cek Keranjang &rarr;</a>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection

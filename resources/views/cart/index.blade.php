@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4 max-w-4xl py-10">
        <h1 class="text-3xl font-bold mb-6 text-neutral-800">Keranjang Belanja</h1>

        {{-- Alert Info/Sukses --}}
        @if (session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg shadow-sm flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <strong class="font-bold">Info:</strong>
                <span class="block sm:inline ml-1">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('cart'))
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-neutral-200">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-neutral-50">
                            <tr class="text-left text-neutral-500 text-sm uppercase tracking-wider">
                                <th class="p-4 font-semibold">Produk</th>
                                <th class="p-4 font-semibold">Harga</th>
                                <th class="p-4 font-semibold text-center">Qty</th>
                                <th class="p-4 font-semibold text-right">Subtotal</th>
                                <th class="p-4 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100">
                            @php $total = 0; @endphp
                            @foreach (session('cart') as $id => $details)
                                @php
                                    $subtotal = $details['price'] * $details['quantity'];
                                    $total += $subtotal;
                                @endphp
                                <tr class="hover:bg-neutral-50/50 transition">
                                    {{-- Kolom Produk --}}
                                    <td class="p-4">
                                        <div class="flex items-center gap-4">
                                            {{-- FIX GAMBAR: Pakai asset storage --}}
                                            @if (isset($details['image']) && $details['image'])
                                                <img src="{{ asset('storage/' . $details['image']) }}"
                                                     class="w-16 h-16 object-cover rounded-lg border border-neutral-200 shadow-sm">
                                            @else
                                                <div class="w-16 h-16 bg-neutral-100 rounded-lg border border-neutral-200 flex items-center justify-center text-xs text-neutral-400 font-medium">
                                                    No Img
                                                </div>
                                            @endif

                                            <span class="font-bold text-neutral-800">{{ $details['name'] }}</span>
                                        </div>
                                    </td>

                                    {{-- Kolom Harga --}}
                                    <td class="p-4 text-neutral-600">
                                        Rp {{ number_format($details['price'], 0, ',', '.') }}
                                    </td>

                                    {{-- Kolom Quantity --}}
                                    <td class="p-4 text-center">
                                        <span class="bg-neutral-100 text-neutral-800 px-3 py-1 rounded-lg font-bold border border-neutral-200">
                                            {{ $details['quantity'] }}
                                        </span>
                                    </td>

                                    {{-- Kolom Subtotal --}}
                                    <td class="p-4 text-right font-bold text-neutral-800">
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </td>

              {{--  --}}
                                    <td class="p-4 text-center">
                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit" class="text-red-500 hover:text-red-700 p-2 hover:bg-red-50 rounded-lg transition" title="Hapus Item">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Footer Total & Tombol --}}
                <div class="p-6 bg-neutral-50 border-t border-neutral-200 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <span class="text-neutral-500 text-sm">Total Pembayaran</span>
                        <h3 class="text-3xl font-bold text-amber-700">Rp {{ number_format($total, 0, ',', '.') }}</h3>
                    </div>

                    <div class="flex gap-3 w-full md:w-auto">
                        <a href="{{ route('menu.index') }}"
                           class="flex-1 md:flex-none px-6 py-3 border border-neutral-300 bg-white text-neutral-700 rounded-full hover:bg-neutral-100 font-bold transition text-center">
                            Lanjut Belanja
                        </a>
                        <a href="{{ route('checkout.index') }}"
                           class="flex-1 md:flex-none bg-black text-white px-8 py-3 rounded-full font-bold hover:bg-neutral-800 transition text-center shadow-lg transform hover:-translate-y-0.5">
                            Checkout Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @else
            {{-- Tampilan Kalau Keranjang Kosong --}}
            <div class="text-center py-20 bg-white rounded-xl border border-dashed border-neutral-300">
                <div class="text-neutral-300 mb-4 flex justify-center">
                    <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-neutral-800 mb-2">Keranjang Masih Kosong</h2>
                <p class="text-neutral-500 mb-6">Yuk, pilih kopi favoritmu dulu!</p>
                <a href="{{ route('menu.index') }}"
                   class="inline-block bg-amber-700 text-white px-8 py-3 rounded-full font-bold hover:bg-amber-800 transition shadow-md">
                    Mulai Pesan
                </a>
            </div>
        @endif
    </div>
@endsection

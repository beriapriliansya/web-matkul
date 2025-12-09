@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-neutral-800">Broadcast WhatsApp</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-neutral-500 hover:text-neutral-900 flex items-center gap-1">
            <span>&larr;</span> Dashboard
        </a>
    </div>

    {{-- Alert Sukses --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg mb-4 flex items-center shadow-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center shadow-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-neutral-200 p-6">

        {{-- Info Target Audiens --}}
        <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mb-6 flex items-start gap-4">
            <div class="bg-blue-100 p-2 rounded-full text-blue-600 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <div>
                <h3 class="font-bold text-blue-800">Target Penerima</h3>
                <p class="text-sm text-blue-600 mt-1">
                    Pesan promo ini akan dikirimkan ke <span class="font-bold text-lg underline">{{ $customerCount }}</span> pelanggan unik yang pernah order.
                </p>
            </div>
        </div>

        {{-- FORM BROADCAST --}}
        <form action="{{ route('admin.broadcast.send') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Input Pesan --}}
            <div class="mb-6">
                <label class="block text-sm font-bold text-neutral-700 mb-2">Isi Pesan Promo</label>
                <textarea name="message" rows="6"
                    class="w-full rounded-lg border-neutral-300 focus:ring-green-500 focus:border-green-500 shadow-sm"
                    placeholder="Halo Kak! 👋&#10;&#10;Ada promo spesial hari ini..." required></textarea>
                <p class="text-xs text-neutral-500 mt-2">
                    *Tips: Gunakan tanda bintang (*) untuk menebalkan teks. Contoh: *Promo Spesial*
                </p>
            </div>

            {{-- Input Gambar --}}
            <div class="mb-8">
                <label class="block text-sm font-bold text-neutral-700 mb-2">Lampirkan Gambar (Opsional)</label>
                <div class="border border-dashed border-neutral-300 rounded-lg p-4 bg-neutral-50">
                    <input type="file" name="image" class="block w-full text-sm text-neutral-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-full file:border-0
                        file:text-sm file:font-semibold
                        file:bg-green-100 file:text-green-700
                        hover:file:bg-green-200 cursor-pointer"
                        accept="image/*">

                    {{-- WARNING PENTING --}}
                    <div class="mt-3 flex items-start gap-2 text-xs text-amber-700 bg-amber-50 p-2 rounded border border-amber-100">
                        <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <p>
                            <strong>Catatan Penting:</strong> Gambar hanya akan terkirim jika website sudah <u>ONLINE (Hosting)</u>.
                            Jika masih di Localhost (XAMPP), gambar mungkin tidak muncul di WA penerima karena server WA tidak bisa mengakses laptop kamu.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tombol Kirim --}}
            <button type="submit" class="w-full bg-green-600 text-white font-bold py-3.5 rounded-lg hover:bg-green-700 transition flex justify-center items-center gap-2 shadow-lg hover:-translate-y-0.5 transform">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                <span>Kirim Broadcast Sekarang</span>
            </button>
        </form>
    </div>
</div>
@endsection

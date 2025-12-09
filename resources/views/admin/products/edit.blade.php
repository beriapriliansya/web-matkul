@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-neutral-800">Edit Menu: {{ $product->name }}</h1>
        <a href="{{ route('admin.products.index') }}" class="text-sm text-neutral-600 hover:underline">&larr; Kembali</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-neutral-200 p-6">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-neutral-700 mb-1">Nama Produk</label>
                <input type="text" name="name" value="{{ $product->name }}" class="w-full rounded-md border-neutral-300 shadow-sm focus:ring-amber-500 focus:border-amber-500" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-1">Kategori</label>
                    <select name="category_id" class="w-full rounded-md border-neutral-300 shadow-sm focus:ring-amber-500 focus:border-amber-500">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-1">Harga (Rupiah)</label>
                    <input type="number" name="price" value="{{ $product->price }}" class="w-full rounded-md border-neutral-300 shadow-sm focus:ring-amber-500 focus:border-amber-500" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-neutral-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full rounded-md border-neutral-300 shadow-sm focus:ring-amber-500 focus:border-amber-500">{{ $product->description }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-neutral-700 mb-1">Ganti Foto (Opsional)</label>
                @if($product->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $product->image) }}" class="h-20 w-20 object-cover rounded-lg border">
                    </div>
                @endif
                <input type="file" name="image" class="block w-full text-sm text-neutral-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
            </div>

            <button type="submit" class="w-full bg-amber-700 hover:bg-amber-800 text-white font-bold py-2 px-4 rounded-lg transition">Update Produk</button>
        </form>
    </div>
</div>
@endsection

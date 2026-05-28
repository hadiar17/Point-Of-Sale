@extends('layouts.app')
@section('title', 'Daftar Produk')
@section('page-title', 'Daftar Produk')

@section('content')
<!-- Filter & Search -->
<form method="GET" class="flex flex-wrap gap-3 mb-5">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Cari nama produk..."
           class="border rounded-lg px-3 py-2 text-sm w-56">
    <select name="category_id" class="border rounded-lg px-3 py-2 text-sm">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
            {{ $cat->icon }} {{ $cat->name }}
        </option>
        @endforeach
    </select>
    <select name="status" class="border rounded-lg px-3 py-2 text-sm">
        <option value="">Semua Status</option>
        <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Tersedia</option>
        <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>Tidak Tersedia</option>
    </select>
    <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg">Cari</button>
    <a href="{{ route('products.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 text-sm rounded-lg">Reset</a>

    @can('create products')
    <a href="{{ route('products.create') }}"
       class="ml-auto px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
        + Tambah Produk
    </a>
    @endcan
</form>

<div class="bg-white rounded-xl border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-4 py-3 font-medium text-gray-600 w-16">Foto</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Nama Produk</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Kategori</th>
                <th class="text-right px-4 py-3 font-medium text-gray-600">Harga Jual</th>
                <th class="text-right px-4 py-3 font-medium text-gray-600">HPP</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($products as $product)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                             class="w-12 h-12 object-cover rounded-lg">
                    @else
                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-xl">🍽️</div>
                    @endif
                </td>
                <td class="px-4 py-3">
                    <div class="font-medium text-gray-800">{{ $product->name }}</div>
                    @if($product->sku)
                        <div class="text-xs text-gray-400">SKU: {{ $product->sku }}</div>
                    @endif
                    @if($product->is_featured)
                        <span class="text-xs bg-yellow-100 text-yellow-700 px-1.5 py-0.5 rounded">⭐ Unggulan</span>
                    @endif
                </td>
                <td class="px-4 py-3 text-gray-600">
                    {{ $product->category->icon ?? '' }} {{ $product->category->name }}
                </td>
                <td class="px-4 py-3 text-right font-semibold text-gray-800">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </td>
                <td class="px-4 py-3 text-right text-gray-500">
                    Rp {{ number_format($product->cost_price, 0, ',', '.') }}
                </td>
                <td class="px-4 py-3 text-center">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $product->is_available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                        {{ $product->is_available ? 'Tersedia' : 'Habis' }}
                    </span>
                </td>
                <td class="px-4 py-3 text-center">
                    <div class="flex items-center justify-center gap-2">
                        @can('edit products')
                        <a href="{{ route('products.edit', $product) }}"
                           class="text-blue-600 hover:underline text-xs">Edit</a>
                        @endcan
                        @can('delete products')
                        <form method="POST" action="{{ route('products.destroy', $product) }}"
                              onsubmit="return confirm('Hapus produk {{ $product->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-xs">Hapus</button>
                        </form>
                        @endcan
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada produk.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
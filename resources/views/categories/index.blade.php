{{-- =====================================================
     resources/views/categories/index.blade.php
     ===================================================== --}}
@extends('layouts.app')
@section('title', 'Kategori Menu')
@section('page-title', 'Kategori Menu')

@section('content')
<div class="flex justify-between mb-5">
    <p class="text-sm text-gray-500">Total: {{ $categories->total() }} kategori</p>
    @can('create categories')
    <a href="{{ route('categories.create') }}"
       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
        + Tambah Kategori
    </a>
    @endcan
</div>

<div class="bg-white rounded-xl border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-center px-4 py-3 font-medium text-gray-600 w-16">Ikon</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Nama</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Deskripsi</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Produk</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Urutan</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($categories as $category)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-center text-2xl">{{ $category->icon ?? '📦' }}</td>
                <td class="px-4 py-3 font-medium text-gray-800">{{ $category->name }}</td>
                <td class="px-4 py-3 text-gray-500 max-w-xs truncate">{{ $category->description ?? '-' }}</td>
                <td class="px-4 py-3 text-center">
                    <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs font-medium">
                        {{ $category->products_count }}
                    </span>
                </td>
                <td class="px-4 py-3 text-center text-gray-600">{{ $category->sort_order }}</td>
                <td class="px-4 py-3 text-center">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $category->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                        {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-4 py-3 text-center">
                    <div class="flex items-center justify-center gap-2">
                        @can('edit categories')
                        <a href="{{ route('categories.edit', $category) }}"
                           class="text-blue-600 hover:underline text-xs">Edit</a>
                        @endcan
                        @can('delete categories')
                        <form method="POST" action="{{ route('categories.destroy', $category) }}"
                              onsubmit="return confirm('Hapus kategori {{ addslashes($category->name) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-xs">Hapus</button>
                        </form>
                        @endcan
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada kategori.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection
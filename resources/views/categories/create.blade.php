@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')
 
@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-xl border p-6">
        <form action="{{ route('categories.store') }}" method="POST" class="space-y-4">
            @csrf
 
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm @error('name') border-red-400 @enderror"
                       placeholder="Kopi, Makanan Berat, Dessert...">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
 
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ikon (Emoji)</label>
                <input type="text" name="icon" value="{{ old('icon') }}" maxlength="10"
                       class="w-full border rounded-lg px-3 py-2 text-sm"
                       placeholder="☕ 🍽️ 🥤 🍰 🍟">
                <p class="text-xs text-gray-400 mt-1">Windows: <kbd class="bg-gray-100 px-1 rounded">Win + .</kbd> &nbsp; Mac: <kbd class="bg-gray-100 px-1 rounded">Ctrl+Cmd+Space</kbd></p>
            </div>
 
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full border rounded-lg px-3 py-2 text-sm"
                          placeholder="Deskripsi singkat...">{{ old('description') }}</textarea>
            </div>
 
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                           class="w-full border rounded-lg px-3 py-2 text-sm">
                    <p class="text-xs text-gray-400 mt-1">Angka kecil tampil lebih awal</p>
                </div>
                <div class="flex items-end pb-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked
                               class="w-4 h-4 text-blue-600 rounded">
                        <span class="text-sm font-medium text-gray-700">Aktif</span>
                    </label>
                </div>
            </div>
 
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
                    Simpan
                </button>
                <a href="{{ route('categories.index') }}"
                   class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
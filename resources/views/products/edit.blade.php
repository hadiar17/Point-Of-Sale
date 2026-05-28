@extends('layouts.app')
@section('title', 'Edit Produk')
@section('page-title', 'Edit: ' . $product->name)

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border p-6">
        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}"
                           class="w-full border rounded-lg px-3 py-2 text-sm @error('name') border-red-400 @enderror">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="category_id" class="w-full border rounded-lg px-3 py-2 text-sm">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">SKU / Kode</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                           class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-sm text-gray-500">Rp</span>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0"
                               class="w-full border rounded-lg pl-8 pr-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">HPP</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-sm text-gray-500">Rp</span>
                        <input type="number" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" min="0"
                               class="w-full border rounded-lg pl-8 pr-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Persiapan (menit)</label>
                    <input type="number" name="preparation_time" value="{{ old('preparation_time', $product->preparation_time) }}" min="0"
                           class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="3"
                              class="w-full border rounded-lg px-3 py-2 text-sm">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto Produk</label>
                    @if($product->image)
                    <div class="mb-2 flex items-center gap-3">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="Current"
                             class="w-20 h-20 object-cover rounded-lg">
                        <span class="text-xs text-gray-500">Foto saat ini. Upload baru untuk mengganti.</span>
                    </div>
                    @endif
                    <input type="file" name="image" accept="image/*"
                           class="w-full border rounded-lg px-3 py-2 text-sm"
                           onchange="previewImage(this)">
                    <img id="preview" src="" alt="Preview" class="mt-2 w-32 h-32 object-cover rounded-lg hidden">
                </div>

                <div class="col-span-2 flex items-center gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_available" value="1"
                               {{ old('is_available', $product->is_available) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 rounded">
                        <span class="text-sm text-gray-700">Tersedia</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1"
                               {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                               class="w-4 h-4 text-yellow-500 rounded">
                        <span class="text-sm text-gray-700">⭐ Menu Unggulan</span>
                    </label>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
                    Simpan Perubahan
                </button>
                <a href="{{ route('products.index') }}"
                   class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage(input) {
    const preview = document.getElementById('preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.classList.remove('hidden'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
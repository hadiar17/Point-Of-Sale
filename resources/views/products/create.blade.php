@extends('layouts.app')
@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk Baru')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border p-6">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full border rounded-lg px-3 py-2 text-sm @error('name') border-red-400 @enderror"
                           placeholder="Contoh: Americano, Nasi Goreng Spesial">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                    <select name="category_id"
                            class="w-full border rounded-lg px-3 py-2 text-sm @error('category_id') border-red-400 @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">SKU / Kode Produk</label>
                    <input type="text" name="sku" value="{{ old('sku') }}"
                           class="w-full border rounded-lg px-3 py-2 text-sm"
                           placeholder="Opsional">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-sm text-gray-500">Rp</span>
                        <input type="number" name="price" value="{{ old('price') }}" min="0" step="500"
                               class="w-full border rounded-lg pl-8 pr-3 py-2 text-sm @error('price') border-red-400 @enderror"
                               placeholder="0">
                    </div>
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Pokok (HPP)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-sm text-gray-500">Rp</span>
                        <input type="number" name="cost_price" value="{{ old('cost_price', 0) }}" min="0" step="500"
                               class="w-full border rounded-lg pl-8 pr-3 py-2 text-sm"
                               placeholder="0">
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Untuk kalkulasi margin keuntungan</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Persiapan (menit)</label>
                    <input type="number" name="preparation_time" value="{{ old('preparation_time', 0) }}" min="0"
                           class="w-full border rounded-lg px-3 py-2 text-sm"
                           placeholder="0">
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="3"
                              class="w-full border rounded-lg px-3 py-2 text-sm"
                              placeholder="Deskripsi menu...">{{ old('description') }}</textarea>
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Foto Produk</label>
                    <input type="file" name="image" accept="image/jpg,image/jpeg,image/png,image/webp"
                           class="w-full border rounded-lg px-3 py-2 text-sm"
                           onchange="previewImage(this)">
                    <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WebP. Maks 2MB</p>
                    <img id="preview" src="" alt="Preview" class="mt-2 w-32 h-32 object-cover rounded-lg hidden">
                </div>

                <div class="flex items-center gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_available" value="1"
                               {{ old('is_available', true) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 rounded">
                        <span class="text-sm text-gray-700">Tersedia</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1"
                               {{ old('is_featured') ? 'checked' : '' }}
                               class="w-4 h-4 text-yellow-500 rounded">
                        <span class="text-sm text-gray-700">⭐ Menu Unggulan</span>
                    </label>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
                    Simpan Produk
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
        reader.onload = e => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
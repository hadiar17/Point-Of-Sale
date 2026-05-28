@extends('layouts.app')
@section('title', 'Tambah Meja')
@section('page-title', 'Tambah Meja Baru')

@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-xl border p-6">
        <form action="{{ route('tables.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama / Nomor Meja <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm @error('name') border-red-400 @enderror"
                       placeholder="Contoh: A1, B2, VIP 1, Outdoor 3">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas (jumlah kursi) <span class="text-red-500">*</span></label>
                <input type="number" name="capacity" value="{{ old('capacity', 4) }}" min="1" max="50"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi / Area</label>
                <input type="text" name="location" value="{{ old('location') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm"
                       placeholder="Contoh: Lantai 1, Outdoor, VIP Room">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" checked
                       id="is_active" class="w-4 h-4 text-blue-600 rounded">
                <label for="is_active" class="text-sm font-medium text-gray-700">Aktif</label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
                    Simpan
                </button>
                <a href="{{ route('tables.index') }}"
                   class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
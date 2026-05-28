@extends('layouts.app')
@section('title', 'Edit Meja')
@section('page-title', 'Edit Meja: ' . $table->name)

@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-xl border p-6">
        <form action="{{ route('tables.update', $table) }}" method="POST" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama / Nomor Meja <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $table->name) }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas</label>
                <input type="number" name="capacity" value="{{ old('capacity', $table->capacity) }}" min="1"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi</label>
                <input type="text" name="location" value="{{ old('location', $table->location) }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border rounded-lg px-3 py-2 text-sm">
                    @foreach(['available' => 'Tersedia', 'occupied' => 'Terisi', 'reserved' => 'Reservasi', 'cleaning' => 'Dibersihkan'] as $val => $label)
                    <option value="{{ $val }}" {{ old('status', $table->status) === $val ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" id="is_active"
                       {{ old('is_active', $table->is_active) ? 'checked' : '' }}
                       class="w-4 h-4 text-blue-600 rounded">
                <label for="is_active" class="text-sm font-medium text-gray-700">Aktif</label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
                    Simpan Perubahan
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
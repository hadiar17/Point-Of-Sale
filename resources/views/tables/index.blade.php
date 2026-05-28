@extends('layouts.app')
@section('title', 'Manajemen Meja')
@section('page-title', 'Manajemen Meja')

@section('content')
<div class="flex justify-between mb-5">
    <p class="text-sm text-gray-500">Total: {{ $tables->total() }} meja</p>
    @can('create tables')
    <a href="{{ route('tables.create') }}"
       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
        + Tambah Meja
    </a>
    @endcan
</div>

<!-- Grid View Meja -->
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 mb-6">
    @foreach($tables as $table)
    <a href="{{ route('tables.show', $table) }}"
       class="bg-white rounded-xl border p-4 text-center hover:shadow-sm transition
              {{ !$table->is_active ? 'opacity-50' : '' }}">
        <div class="text-3xl mb-2">
            {{ $table->status === 'available' ? '🟢' : ($table->status === 'occupied' ? '🔴' : ($table->status === 'reserved' ? '🟡' : '🔵')) }}
        </div>
        <div class="font-semibold text-gray-800 text-sm">Meja {{ $table->name }}</div>
        <div class="text-xs text-gray-400 mt-0.5">{{ $table->capacity }} kursi</div>
        <div class="text-xs mt-1 px-2 py-0.5 rounded-full inline-block
            {{ $table->status === 'available' ? 'bg-green-100 text-green-700' : '' }}
            {{ $table->status === 'occupied' ? 'bg-red-100 text-red-700' : '' }}
            {{ $table->status === 'reserved' ? 'bg-yellow-100 text-yellow-700' : '' }}
            {{ $table->status === 'cleaning' ? 'bg-blue-100 text-blue-700' : '' }}">
            {{ match($table->status) {
                'available' => 'Tersedia',
                'occupied'  => 'Terisi',
                'reserved'  => 'Reservasi',
                'cleaning'  => 'Dibersihkan',
            } }}
        </div>
        @if($table->location)
        <div class="text-xs text-gray-400 mt-1">📍 {{ $table->location }}</div>
        @endif
    </a>
    @endforeach
</div>

<!-- Table List -->
<div class="bg-white rounded-xl border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Nama Meja</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Kapasitas</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Lokasi</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($tables as $table)
            <tr class="hover:bg-gray-50 {{ !$table->is_active ? 'opacity-50' : '' }}">
                <td class="px-4 py-3 font-medium">Meja {{ $table->name }}</td>
                <td class="px-4 py-3 text-center">{{ $table->capacity }} kursi</td>
                <td class="px-4 py-3 text-gray-500">{{ $table->location ?? '-' }}</td>
                <td class="px-4 py-3 text-center">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $table->status === 'available' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $table->status === 'occupied' ? 'bg-red-100 text-red-700' : '' }}
                        {{ $table->status === 'reserved' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $table->status === 'cleaning' ? 'bg-blue-100 text-blue-700' : '' }}">
                        {{ match($table->status) {
                            'available' => 'Tersedia',
                            'occupied'  => 'Terisi',
                            'reserved'  => 'Reservasi',
                            'cleaning'  => 'Dibersihkan',
                        } }}
                    </span>
                </td>
                <td class="px-4 py-3 text-center">
                    <div class="flex items-center justify-center gap-2">
                        @can('edit tables')
                        <a href="{{ route('tables.edit', $table) }}"
                           class="text-blue-600 hover:underline text-xs">Edit</a>
                        @endcan
                        @can('delete tables')
                        <form method="POST" action="{{ route('tables.destroy', $table) }}"
                              onsubmit="return confirm('Hapus Meja {{ $table->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-xs">Hapus</button>
                        </form>
                        @endcan
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $tables->links() }}</div>
@endsection
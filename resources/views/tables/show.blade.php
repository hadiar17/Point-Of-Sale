@extends('layouts.app')
@section('title', 'Detail Meja')
@section('page-title', 'Meja ' . $table->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Info Meja -->
    <div class="bg-white rounded-xl border p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Informasi Meja</h3>
        <dl class="space-y-3 text-sm">
            <div class="flex justify-between">
                <dt class="text-gray-500">Nama</dt>
                <dd class="font-medium">Meja {{ $table->name }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Kapasitas</dt>
                <dd>{{ $table->capacity }} kursi</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Lokasi</dt>
                <dd>{{ $table->location ?? '-' }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Status</dt>
                <dd>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $table->status === 'available' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ ucfirst($table->status) }}
                    </span>
                </dd>
            </div>
        </dl>
        @can('edit tables')
        <a href="{{ route('tables.edit', $table) }}"
           class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white text-sm rounded-lg">
            Edit Meja
        </a>
        @endcan
    </div>

    <!-- Order Aktif -->
    <div class="bg-white rounded-xl border p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Order Aktif</h3>
        @if($table->activeOrder)
            @php $order = $table->activeOrder; @endphp
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">No. Order</span>
                    <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:underline font-medium">
                        {{ $order->order_number }}
                    </a>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Status</span>
                    <span>{{ ucfirst($order->status) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Total Item</span>
                    <span>{{ $order->items->count() }} item</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Total</span>
                    <span class="font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        @else
            <p class="text-gray-400 text-sm">Tidak ada order aktif.</p>
            @can('create orders')
            <a href="{{ route('orders.create') }}"
               class="mt-3 inline-block px-4 py-2 bg-green-600 text-white text-sm rounded-lg">
                Buat Order Baru
            </a>
            @endcan
        @endif
    </div>
</div>

<!-- Riwayat Order -->
<div class="bg-white rounded-xl border mt-6">
    <div class="p-4 border-b">
        <h3 class="font-semibold text-gray-800">Riwayat Order</h3>
    </div>
    <div class="divide-y text-sm">
        @forelse($history as $order)
        <div class="px-4 py-3 flex justify-between items-center">
            <div>
                <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:underline font-medium">
                    {{ $order->order_number }}
                </a>
                <span class="text-gray-400 ml-2">{{ $order->paid_at?->format('d/m/Y H:i') ?? $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <span class="font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
        </div>
        @empty
        <p class="px-4 py-4 text-gray-400">Belum ada riwayat order.</p>
        @endforelse
    </div>
</div>
@endsection
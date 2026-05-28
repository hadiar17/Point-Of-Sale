@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Statistik hari ini -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border p-5">
        <div class="text-sm text-gray-500 mb-1">Pendapatan Hari Ini</div>
        <div class="text-2xl font-bold text-gray-900">
            Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}
        </div>
    </div>
    <div class="bg-white rounded-xl border p-5">
        <div class="text-sm text-gray-500 mb-1">Total Order Hari Ini</div>
        <div class="text-2xl font-bold text-blue-600">{{ $stats['today_orders'] }}</div>
    </div>
    <div class="bg-white rounded-xl border p-5">
        <div class="text-sm text-gray-500 mb-1">Order Aktif</div>
        <div class="text-2xl font-bold text-orange-500">{{ $stats['pending_orders'] }}</div>
    </div>
    <div class="bg-white rounded-xl border p-5">
        <div class="text-sm text-gray-500 mb-1">Meja Tersedia</div>
        <div class="text-2xl font-bold text-green-600">
            {{ $stats['available_tables'] }} / {{ $stats['total_tables'] }}
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Order Aktif Terbaru -->
    <div class="bg-white rounded-xl border">
        <div class="p-4 border-b flex items-center justify-between">
            <h3 class="font-semibold text-gray-800">Order Aktif</h3>
            <a href="{{ route('orders.index') }}" class="text-sm text-blue-600 hover:underline">Lihat Semua →</a>
        </div>
        <div class="divide-y">
            @forelse($recentOrders as $order)
            <div class="p-4 flex items-center gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-2">
                        <span class="font-medium text-sm">{{ $order->order_number }}</span>
                        <span class="text-xs px-2 py-0.5 rounded-full
                            {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $order->status === 'preparing' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $order->status === 'ready' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $order->status === 'confirmed' ? 'bg-purple-100 text-purple-700' : '' }}
                        ">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div class="text-xs text-gray-500 mt-0.5">
                        {{ $order->table ? 'Meja '.$order->table->name : 'Takeaway' }}
                        · {{ $order->items->count() }} item
                        · {{ $order->created_at->diffForHumans() }}
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-sm font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                    <a href="{{ route('orders.show', $order) }}" class="text-xs text-blue-600">Detail</a>
                </div>
            </div>
            @empty
            <p class="p-4 text-sm text-gray-500">Tidak ada order aktif.</p>
            @endforelse
        </div>
    </div>

    <!-- Menu Terlaris -->
    <div class="bg-white rounded-xl border">
        <div class="p-4 border-b">
            <h3 class="font-semibold text-gray-800">Menu Terlaris Hari Ini</h3>
        </div>
        <div class="divide-y">
            @forelse($topProducts as $i => $product)
            <div class="p-4 flex items-center gap-3">
                <div class="w-7 h-7 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-sm font-bold">
                    {{ $i + 1 }}
                </div>
                <div class="flex-1">
                    <div class="text-sm font-medium">{{ $product->product_name }}</div>
                    <div class="text-xs text-gray-500">{{ $product->total_qty }} porsi terjual</div>
                </div>
                <div class="text-sm font-semibold text-gray-800">
                    Rp {{ number_format($product->total_revenue, 0, ',', '.') }}
                </div>
            </div>
            @empty
            <p class="p-4 text-sm text-gray-500">Belum ada penjualan hari ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
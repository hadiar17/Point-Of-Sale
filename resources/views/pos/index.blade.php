@extends('layouts.app')
@section('title', 'Kasir / POS')
@section('page-title', 'Kasir — Antrian Pembayaran')

@section('content')

@if($orders->isEmpty())
<div class="bg-white rounded-xl border py-16 text-center">
    <div class="text-6xl mb-4">✅</div>
    <h3 class="text-lg font-semibold text-gray-700 mb-1">Tidak Ada Antrian Pembayaran</h3>
    <p class="text-sm text-gray-400 mb-4">Order yang sudah "served" akan muncul di sini untuk dibayar.</p>
    <a href="{{ route('orders.create') }}"
       class="inline-block px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
        + Buat Order Baru
    </a>
</div>
@else
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($orders as $order)
    <div class="bg-white rounded-xl border hover:shadow-md transition overflow-hidden">

        {{-- Header --}}
        <div class="px-4 py-3 border-b flex items-center justify-between bg-indigo-50">
            <div>
                <div class="font-bold text-gray-800 text-sm">{{ $order->order_number }}</div>
                <div class="text-xs text-gray-500 mt-0.5">
                    {{ $order->table ? '🪑 Meja '.$order->table->name : ($order->type === 'takeaway' ? '🥡 Takeaway' : '🛵 Delivery') }}
                </div>
            </div>
            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">
                🪑 Served
            </span>
        </div>

        {{-- Items --}}
        <div class="px-4 py-3 max-h-40 overflow-y-auto">
            @foreach($order->items->where('status','!=','cancelled') as $item)
            <div class="flex justify-between text-xs py-0.5">
                <span class="text-gray-600">{{ $item->quantity }}× {{ $item->product_name }}</span>
                <span class="font-medium">Rp {{ number_format($item->subtotal,0,',','.') }}</span>
            </div>
            @endforeach
            @if($order->notes)
            <div class="mt-1 text-xs text-amber-700 bg-amber-50 rounded px-2 py-1">📝 {{ $order->notes }}</div>
            @endif
        </div>

        {{-- Footer --}}
        <div class="px-4 py-3 border-t bg-gray-50 flex items-center justify-between">
            <div>
                <div class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</div>
                <div class="font-bold text-gray-900 text-base">
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </div>
            </div>
            <a href="{{ route('pos.show', $order) }}"
               class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded-lg">
                💳 Bayar
            </a>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
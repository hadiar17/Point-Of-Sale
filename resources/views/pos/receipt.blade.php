@extends('layouts.app')
@section('title', 'Struk Pembayaran')
@section('page-title', 'Struk Pembayaran')

@section('content')
<div class="max-w-sm mx-auto">
    {{-- Alert Sukses --}}
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4 text-center">
        <div class="text-3xl mb-1">✅</div>
        <div class="font-semibold text-green-800">Pembayaran Berhasil!</div>
        <div class="text-sm text-green-600">{{ $order->order_number }}</div>
    </div>

    {{-- Struk --}}
    <div class="bg-white rounded-xl border p-5 font-mono text-sm" id="receipt-area">
        <div class="text-center mb-4">
            <h2 class="text-lg font-bold">{{ \App\Models\Setting::getValue('cafe_name', 'Cafe Kita') }}</h2>
            <p class="text-xs text-gray-500">{{ \App\Models\Setting::getValue('cafe_address') }}</p>
            <p class="text-xs text-gray-500">{{ \App\Models\Setting::getValue('cafe_phone') }}</p>
        </div>

        <div class="border-t border-dashed pt-3 mb-3 text-xs space-y-1">
            <div class="flex justify-between">
                <span class="text-gray-500">No. Order</span>
                <span class="font-semibold">{{ $order->order_number }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Tanggal</span>
                <span>{{ $order->paid_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Kasir</span>
                <span>{{ $order->user->name }}</span>
            </div>
            @if($order->table)
            <div class="flex justify-between">
                <span class="text-gray-500">Meja</span>
                <span>{{ $order->table->name }}</span>
            </div>
            @endif
        </div>

        <div class="border-t border-dashed py-3 mb-3">
            @foreach($order->items as $item)
            <div class="mb-1">
                <div class="font-semibold text-xs">{{ $item->quantity }}× {{ $item->product_name }}</div>
                <div class="flex justify-between text-xs text-gray-500">
                    <span>@ Rp {{ number_format($item->price,0,',','.') }}</span>
                    <span>Rp {{ number_format($item->subtotal,0,',','.') }}</span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="border-t border-dashed pt-3 text-xs space-y-1">
            <div class="flex justify-between">
                <span class="text-gray-500">Subtotal</span>
                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($order->service_charge > 0)
            <div class="flex justify-between">
                <span class="text-gray-500">Service Charge</span>
                <span>Rp {{ number_format($order->service_charge, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($order->tax_amount > 0)
            <div class="flex justify-between">
                <span class="text-gray-500">Pajak</span>
                <span>Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($order->discount_amount > 0)
            <div class="flex justify-between text-green-600">
                <span>Diskon</span>
                <span>−Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="flex justify-between font-bold text-sm pt-1 border-t border-dashed">
                <span>TOTAL</span>
                <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">{{ strtoupper($order->payment_method) }}</span>
                <span>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</span>
            </div>
            @if($order->change_amount > 0)
            <div class="flex justify-between">
                <span class="text-gray-500">Kembalian</span>
                <span>Rp {{ number_format($order->change_amount, 0, ',', '.') }}</span>
            </div>
            @endif
        </div>

        <div class="border-t border-dashed mt-3 pt-3 text-center text-xs text-gray-500">
            {{ \App\Models\Setting::getValue('receipt_footer', 'Terima kasih telah berkunjung!') }}
        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="flex gap-3 mt-4">
        <a href="{{ route('pos.print', $order) }}" target="_blank"
           class="flex-1 py-2.5 bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium rounded-lg text-center">
            🖨️ Cetak PDF
        </a>
        <a href="{{ route('pos.index') }}"
           class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg text-center">
            ← Kembali
        </a>
    </div>
</div>
@endsection
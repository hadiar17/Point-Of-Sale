@extends('layouts.app')
@section('page-title', 'Proses Pembayaran')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl border">
        <!-- Header Order -->
        <div class="p-5 border-b flex items-center justify-between">
            <div>
                <h2 class="font-bold text-lg">{{ $order->order_number }}</h2>
                <p class="text-sm text-gray-500">
                    {{ $order->table ? 'Meja '.$order->table->name : ucfirst($order->type) }}
                    · {{ $order->created_at->format('H:i') }}
                </p>
            </div>
            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                {{ ucfirst($order->status) }}
            </span>
        </div>

        <!-- Item List -->
        <div class="divide-y">
            @foreach($order->items as $item)
            <div class="px-5 py-3 flex items-center gap-3">
                <span class="text-gray-500 text-sm w-8 text-center">{{ $item->quantity }}x</span>
                <div class="flex-1">
                    <div class="text-sm font-medium">{{ $item->product_name }}</div>
                    @if($item->notes)
                        <div class="text-xs text-gray-400">{{ $item->notes }}</div>
                    @endif
                </div>
                <div class="text-sm text-right">
                    <div class="font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                    <div class="text-gray-400">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Ringkasan Harga -->
        <div class="p-5 border-t bg-gray-50">
            <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-600">Subtotal</span>
                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($order->service_charge > 0)
            <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-600">Service Charge</span>
                <span>Rp {{ number_format($order->service_charge, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($order->tax_amount > 0)
            <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-600">Pajak</span>
                <span>Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($order->discount_amount > 0)
            <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-600">Diskon</span>
                <span class="text-green-600">−Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="flex justify-between font-bold text-base pt-2 border-t mt-2">
                <span>Total</span>
                <span class="text-blue-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Form Pembayaran -->
        <form action="{{ route('pos.process', $order) }}" method="POST" class="p-5" x-data="payment({{ $order->total_amount }})">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-2 block">Metode Pembayaran</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach(['cash' => '💵 Tunai', 'qris' => '📱 QRIS', 'transfer' => '🏦 Transfer', 'debit' => '💳 Debit', 'kredit' => '💳 Kredit'] as $val => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="{{ $val }}" x-model="method" class="sr-only">
                            <div :class="method === '{{ $val }}' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white border text-gray-700 hover:border-blue-300'"
                                 class="px-3 py-2 rounded-lg text-center text-sm font-medium transition">
                                {{ $label }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div x-show="method === 'cash'">
                    <label class="text-sm font-medium text-gray-700">Nominal Bayar</label>
                    <input type="number" name="paid_amount" x-model="paid" :min="{{ $order->total_amount }}"
                           class="mt-1 w-full border rounded-lg px-3 py-2 text-right text-lg font-semibold"
                           placeholder="0">
                    <div x-show="paid >= {{ $order->total_amount }}" class="mt-2 p-3 bg-green-50 rounded-lg flex justify-between text-sm">
                        <span class="text-gray-600">Kembalian</span>
                        <span class="font-bold text-green-600" x-text="'Rp ' + (paid - {{ $order->total_amount }}).toLocaleString('id-ID')"></span>
                    </div>
                </div>

                <div x-show="method !== 'cash' && method !== null">
                    <input type="hidden" name="paid_amount" :value="{{ $order->total_amount }}">
                    <label class="text-sm font-medium text-gray-700">No. Referensi (opsional)</label>
                    <input type="text" name="reference_number"
                           class="mt-1 w-full border rounded-lg px-3 py-2 text-sm"
                           placeholder="Masukkan no. referensi transaksi">
                </div>

                <button type="submit"
                        :disabled="!method || (method === 'cash' && paid < {{ $order->total_amount }})"
                        class="w-full py-3 bg-green-600 hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed
                               text-white font-semibold rounded-xl text-base transition">
                    ✅ Proses Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function payment(total) {
    return {
        method: null,
        paid: total,
        total: total,
    }
}
</script>
@endpush
@extends('layouts.app')
@section('title', 'Detail Order')
@section('page-title', 'Detail Order: ' . $order->order_number)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Kiri: Item Order --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Banner status ready --}}
        @if($order->status === 'ready')
        <div class="bg-teal-50 border-2 border-teal-400 rounded-xl p-4 flex items-center gap-4">
            <div class="text-4xl">🍽️</div>
            <div class="flex-1">
                <div class="font-bold text-teal-800 text-base">Pesanan Siap Diantarkan!</div>
                <div class="text-sm text-teal-600">Dapur sudah selesai. Antar ke meja pelanggan lalu klik tombol Served.</div>
            </div>
            @canany(['edit orders', 'process payments'])
            <form method="POST" action="{{ route('orders.served', $order) }}">
                @csrf
                <button type="submit"
                        class="px-5 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-bold rounded-xl text-sm transition">
                    🍽️ Tandai Served
                </button>
            </form>
            @endcanany
        </div>
        @endif

        {{-- Banner status served --}}
        @if($order->status === 'served')
        <div class="bg-indigo-50 border-2 border-indigo-300 rounded-xl p-4 flex items-center gap-4">
            <div class="text-4xl">🪑</div>
            <div class="flex-1">
                <div class="font-bold text-indigo-800 text-base">Pesanan Sudah Diantarkan</div>
                <div class="text-sm text-indigo-600">Silakan proses pembayaran di kasir.</div>
            </div>
            @can('process payments')
            <a href="{{ route('pos.show', $order) }}"
               class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white font-bold rounded-xl text-sm transition">
                💳 Proses Bayar
            </a>
            @endcan
        </div>
        @endif

        {{-- Daftar item --}}
        <div class="bg-white rounded-xl border">
            <div class="p-4 border-b flex items-center justify-between">
                <h3 class="font-semibold text-gray-800">Item Pesanan</h3>
                <span class="text-xs text-gray-400">{{ $order->items->count() }} item</span>
            </div>
            <div class="divide-y">
                @foreach($order->items as $item)
                <div class="px-4 py-3 flex items-start gap-3">
                    <span class="text-gray-400 font-semibold w-8 pt-0.5 text-sm text-center">
                        {{ $item->quantity }}×
                    </span>
                    <div class="flex-1">
                        <div class="font-medium text-sm text-gray-800">{{ $item->product_name }}</div>
                        @if($item->notes)
                        <div class="text-xs text-amber-600 mt-0.5">📝 {{ $item->notes }}</div>
                        @endif
                        <div class="text-xs text-gray-400 mt-0.5">
                            @ Rp {{ number_format($item->price, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="text-right flex flex-col items-end gap-1">
                        <div class="text-sm font-semibold">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </div>
                        @php
                            $ic = [
                                'pending'   => 'bg-yellow-100 text-yellow-700',
                                'preparing' => 'bg-blue-100 text-blue-700',
                                'ready'     => 'bg-teal-100 text-teal-700',
                                'served'    => 'bg-indigo-100 text-indigo-600',
                                'cancelled' => 'bg-red-100 text-red-600',
                            ];
                            $il = [
                                'pending'   => '⏳',
                                'preparing' => '🔥',
                                'ready'     => '✅',
                                'served'    => '🪑',
                                'cancelled' => '❌',
                            ];
                        @endphp
                        <span class="text-xs px-1.5 py-0.5 rounded-full {{ $ic[$item->status] ?? 'bg-gray-100 text-gray-500' }}">
                            {{ ($il[$item->status] ?? '') }} {{ ucfirst($item->status) }}
                        </span>
                    </div>
                    {{-- Hapus item (hanya jika pending) --}}
                    @if(in_array($order->status, ['pending','confirmed']) && $item->status === 'pending')
                    @can('edit orders')
                    <form method="POST" action="{{ route('orders.removeItem', [$order, $item]) }}"
                          onsubmit="return confirm('Hapus item ini?')" class="ml-1">
                        @csrf @method('DELETE')
                        <button class="text-red-300 hover:text-red-500 text-xl leading-none">×</button>
                    </form>
                    @endcan
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        {{-- Form tambah item (hanya jika belum dimasak) --}}
        @if(in_array($order->status, ['pending','confirmed']))
        @can('edit orders')
        <div class="bg-white rounded-xl border p-4">
            <h4 class="font-medium text-gray-700 mb-3 text-sm">+ Tambah Item ke Order</h4>
            <form action="{{ route('orders.addItem', $order) }}" method="POST"
                  class="flex gap-2 flex-wrap items-end">
                @csrf
                <div class="flex-1 min-w-40">
                    <label class="text-xs text-gray-500 mb-1 block">Menu</label>
                    <select name="product_id" class="w-full border rounded-lg px-3 py-2 text-sm" required>
                        <option value="">-- Pilih Menu --</option>
                        @foreach(\App\Models\Category::active()->with(['products' => fn($q)=>$q->available()])->get() as $cat)
                            <optgroup label="{{ $cat->icon }} {{ $cat->name }}">
                                @foreach($cat->products as $prod)
                                <option value="{{ $prod->id }}">
                                    {{ $prod->name }} — Rp {{ number_format($prod->price,0,',','.') }}
                                </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
                <div class="w-20">
                    <label class="text-xs text-gray-500 mb-1 block">Qty</label>
                    <input type="number" name="quantity" value="1" min="1"
                           class="w-full border rounded-lg px-3 py-2 text-sm text-center">
                </div>
                <div class="flex-1 min-w-32">
                    <label class="text-xs text-gray-500 mb-1 block">Catatan</label>
                    <input type="text" name="notes" placeholder="Opsional"
                           class="w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg font-medium">
                    Tambah
                </button>
            </form>
        </div>
        @endcan
        @endif
    </div>

    {{-- Kanan: Info & Aksi --}}
    <div class="space-y-4">

        {{-- Timeline status --}}
        <div class="bg-white rounded-xl border p-4">
            <h3 class="font-semibold text-gray-800 mb-3 text-sm">Alur Status</h3>
            @php
                $steps = [
                    'confirmed' => ['label' => 'Order Diterima',    'icon' => '✅'],
                    'preparing' => ['label' => 'Dimasak Dapur',     'icon' => '🔥'],
                    'ready'     => ['label' => 'Siap Diantar',      'icon' => '🍽️'],
                    'served'    => ['label' => 'Sudah ke Meja',     'icon' => '🪑'],
                    'paid'      => ['label' => 'Lunas',             'icon' => '💰'],
                ];
                $statusOrder = array_keys($steps);
                $currentIdx  = array_search($order->status, $statusOrder);
            @endphp
            <div class="space-y-2">
                @foreach($steps as $key => $step)
                @php
                    $idx   = array_search($key, $statusOrder);
                    $done  = $currentIdx !== false && $idx <= $currentIdx && $order->status !== 'cancelled';
                    $active = $order->status === $key;
                @endphp
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-sm flex-shrink-0
                        {{ $active ? 'bg-blue-600 text-white ring-2 ring-blue-300' : ($done ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-400') }}">
                        {{ $done ? '✓' : $step['icon'] }}
                    </div>
                    <span class="text-sm {{ $active ? 'font-bold text-gray-900' : ($done ? 'text-gray-600' : 'text-gray-400') }}">
                        {{ $step['label'] }}
                    </span>
                    @if($active)
                    <span class="ml-auto text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">Sekarang</span>
                    @endif
                </div>
                @endforeach
                @if($order->status === 'cancelled')
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 rounded-full bg-red-500 text-white flex items-center justify-center text-sm">❌</div>
                    <span class="text-sm font-bold text-red-600">Dibatalkan</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Info Order --}}
        <div class="bg-white rounded-xl border p-4">
            <h3 class="font-semibold text-gray-800 mb-3 text-sm">Info Order</h3>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500">No. Order</dt>
                    <dd class="font-medium">{{ $order->order_number }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Meja / Tipe</dt>
                    <dd>{{ $order->table ? 'Meja '.$order->table->name : ucfirst($order->type) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Dibuat oleh</dt>
                    <dd>{{ $order->user->name }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Waktu</dt>
                    <dd>{{ $order->created_at->format('d/m/Y H:i') }}</dd>
                </div>
                @if($order->notes)
                <div class="pt-2 border-t">
                    <dt class="text-gray-500 mb-1">Catatan</dt>
                    <dd class="bg-amber-50 text-amber-800 px-3 py-2 rounded-lg text-xs">{{ $order->notes }}</dd>
                </div>
                @endif
            </dl>
        </div>

        {{-- Ringkasan Harga --}}
        <div class="bg-white rounded-xl border p-4">
            <h3 class="font-semibold text-gray-800 mb-3 text-sm">Ringkasan Harga</h3>
            <div class="space-y-2 text-sm">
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
                <div class="flex justify-between font-bold text-base pt-2 border-t">
                    <span>Total</span>
                    <span class="text-blue-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                @if($order->status === 'paid')
                <div class="pt-2 border-t space-y-1 text-xs">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Metode</span>
                        <span class="uppercase font-medium">{{ $order->payment_method }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Dibayar</span>
                        <span>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</span>
                    </div>
                    @if(($order->change_amount ?? 0) > 0)
                    <div class="flex justify-between">
                        <span class="text-gray-500">Kembalian</span>
                        <span>Rp {{ number_format($order->change_amount, 0, ',', '.') }}</span>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="space-y-2">
            @if($order->status === 'paid')
            <a href="{{ route('pos.receipt', $order) }}"
               class="block w-full text-center py-2.5 bg-gray-700 hover:bg-gray-800 text-white font-medium rounded-xl text-sm">
                🧾 Lihat Struk
            </a>
            @endif

            @if(in_array($order->status, ['pending','confirmed']))
            @can('cancel orders')
            <form method="POST" action="{{ route('orders.cancel', $order) }}"
                  onsubmit="return confirm('Yakin batalkan order ini?')">
                @csrf
                <button type="submit"
                        class="w-full py-2.5 bg-red-50 hover:bg-red-100 text-red-600 font-medium rounded-xl text-sm border border-red-200">
                    ❌ Batalkan Order
                </button>
            </form>
            @endcan
            @endif

            <a href="{{ route('orders.index') }}"
               class="block w-full text-center py-2 text-gray-500 hover:text-gray-700 text-sm">
                ← Kembali ke Daftar
            </a>
        </div>

    </div>
</div>
@endsection
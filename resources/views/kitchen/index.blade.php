<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dapur — Kitchen Display</title>
    @vite(['resources/css/app.css'])
    <style>
        body { background:#111827; color:white; min-height:100vh; font-family:sans-serif; }
        .pulse { animation: pulse 2s cubic-bezier(0.4,0,0.6,1) infinite; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.6} }
        /* Warna border berdasarkan usia order */
        .order-new     { border-color: #facc15; }   /* < 5 mnt: kuning */
        .order-waiting { border-color: #f97316; }   /* 5-15 mnt: oranye */
        .order-late    { border-color: #ef4444; }   /* > 15 mnt: merah */
    </style>
</head>
<body>

{{-- ========== HEADER ========== --}}
<header class="bg-gray-800 px-4 py-3 flex items-center justify-between border-b border-gray-700 sticky top-0 z-10">
    <div class="flex items-center gap-3">
        <h1 class="text-lg font-bold">👨‍🍳 Dapur</h1>
        @php $totalActive = $newOrders->count() + $preparingOrders->count(); @endphp
        @if($totalActive > 0)
        <span class="px-3 py-1 bg-red-600 rounded-full text-xs font-bold pulse">
            {{ $totalActive }} order aktif
        </span>
        @else
        <span class="px-3 py-1 bg-green-600 rounded-full text-xs font-semibold">Kosong</span>
        @endif
    </div>

    <div class="flex items-center gap-3">
        <span class="text-gray-400 text-sm hidden sm:block" id="clock"></span>
        <div class="flex items-center gap-2">
            <div class="text-right hidden sm:block">
                <div class="text-sm font-medium leading-tight">{{ auth()->user()->name }}</div>
                <div class="text-xs text-gray-400">Dapur</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="px-3 py-1.5 bg-red-800 hover:bg-red-700 text-white text-xs font-semibold rounded-lg transition">
                    🚪 Keluar
                </button>
            </form>
        </div>
    </div>
</header>

{{-- ========== KOSONG ========== --}}
@if($newOrders->isEmpty() && $preparingOrders->isEmpty())
<div class="flex flex-col items-center justify-center" style="min-height: calc(100vh - 60px)">
    <div class="text-7xl mb-4">✅</div>
    <h2 class="text-2xl font-bold text-gray-400 mb-1">Tidak Ada Order</h2>
    <p class="text-gray-600 text-sm">Halaman ini refresh otomatis tiap 20 detik</p>
</div>

{{-- ========== ADA ORDER ========== --}}
@else
<div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-4">

    {{-- ===== KOLOM KIRI: ORDER MASUK ===== --}}
    <div>
        <div class="flex items-center gap-2 mb-3">
            <h2 class="text-base font-bold text-yellow-400">🆕 Order Masuk</h2>
            <span class="bg-yellow-500 text-black text-xs px-2 py-0.5 rounded-full font-bold">
                {{ $newOrders->count() }}
            </span>
        </div>

        @forelse($newOrders as $order)
        @php
            $menit = $order->created_at->diffInMinutes(now());
            $borderClass = $menit < 5 ? 'order-new' : ($menit < 15 ? 'order-waiting' : 'order-late');
        @endphp
        <div class="bg-gray-800 rounded-xl p-4 mb-3 border-2 {{ $borderClass }}">

            {{-- Info order --}}
            <div class="flex items-start justify-between mb-2">
                <div>
                    <span class="font-black text-yellow-400 text-lg">{{ $order->order_number }}</span>
                    <span class="text-gray-400 text-sm ml-2">
                        {{ $order->table ? '🪑 '.$order->table->name : '🥡 '.ucfirst($order->type) }}
                    </span>
                </div>
                {{-- Timer warna merah kalau > 15 menit --}}
                <span class="text-xs font-semibold px-2 py-1 rounded-lg
                    {{ $menit >= 15 ? 'bg-red-900 text-red-300 pulse' : ($menit >= 5 ? 'bg-orange-900 text-orange-300' : 'bg-gray-700 text-gray-400') }}">
                    ⏱ {{ $menit }}m
                </span>
            </div>

            @if($order->notes)
            <div class="text-xs bg-yellow-900/40 border border-yellow-700/30 text-yellow-300 px-3 py-2 rounded-lg mb-3">
                📝 {{ $order->notes }}
            </div>
            @endif

            {{-- Daftar item --}}
            <div class="space-y-1.5 mb-3">
                @foreach($order->items->whereNotIn('status', ['cancelled']) as $item)
                <div class="flex items-center gap-2 bg-gray-700/50 rounded-lg px-3 py-2">
                    <span class="text-2xl font-black w-8 text-center leading-none">{{ $item->quantity }}</span>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-sm truncate">{{ $item->product_name }}</div>
                        @if($item->notes)
                        <div class="text-xs text-yellow-300 mt-0.5">📝 {{ $item->notes }}</div>
                        @endif
                    </div>
                    {{-- Tombol per item --}}
                    @if($item->status === 'pending')
                    <form method="POST" action="{{ route('kitchen.updateItem', $item) }}">
                        @csrf
                        <button type="submit"
                                class="px-3 py-1 bg-yellow-600 hover:bg-yellow-500 text-white text-xs rounded-lg font-bold transition whitespace-nowrap">
                            🔥 Masak
                        </button>
                    </form>
                    @elseif($item->status === 'preparing')
                    <form method="POST" action="{{ route('kitchen.updateItem', $item) }}">
                        @csrf
                        <button type="submit"
                                class="px-3 py-1 bg-green-700 hover:bg-green-600 text-white text-xs rounded-lg font-bold transition whitespace-nowrap">
                            ✅ Selesai
                        </button>
                    </form>
                    @elseif($item->status === 'ready')
                    <span class="px-2 py-1 bg-green-900 text-green-400 text-xs rounded-lg font-semibold">✅ Siap</span>
                    @endif
                </div>
                @endforeach
            </div>

            {{-- Tombol selesaikan semua --}}
            <form method="POST" action="{{ route('kitchen.orderReady', $order) }}">
                @csrf
                <button type="submit"
                        class="w-full py-2.5 bg-green-700 hover:bg-green-600 text-white text-sm font-black rounded-xl transition">
                    ✅ SEMUA SIAP — Kirim ke Waiter
                </button>
            </form>
        </div>
        @empty
        <div class="text-center py-10 text-gray-700">
            <div class="text-4xl mb-2">✅</div>
            <p class="text-sm">Tidak ada order baru</p>
        </div>
        @endforelse
    </div>

    {{-- ===== KOLOM KANAN: SEDANG DIMASAK ===== --}}
    <div>
        <div class="flex items-center gap-2 mb-3">
            <h2 class="text-base font-bold text-orange-400">🔥 Sedang Dimasak</h2>
            <span class="bg-orange-500 text-black text-xs px-2 py-0.5 rounded-full font-bold">
                {{ $preparingOrders->count() }}
            </span>
        </div>

        @forelse($preparingOrders as $order)
        @php
            $menit = $order->created_at->diffInMinutes(now());
            $borderClass = $menit < 5 ? 'order-new' : ($menit < 15 ? 'order-waiting' : 'order-late');
        @endphp
        <div class="bg-gray-800 rounded-xl p-4 mb-3 border-2 {{ $borderClass }}">

            <div class="flex items-start justify-between mb-2">
                <div>
                    <span class="font-black text-orange-400 text-lg">{{ $order->order_number }}</span>
                    <span class="text-gray-400 text-sm ml-2">
                        {{ $order->table ? '🪑 '.$order->table->name : '🥡 '.ucfirst($order->type) }}
                    </span>
                </div>
                <span class="text-xs font-semibold px-2 py-1 rounded-lg
                    {{ $menit >= 15 ? 'bg-red-900 text-red-300 pulse' : ($menit >= 5 ? 'bg-orange-900 text-orange-300' : 'bg-gray-700 text-gray-400') }}">
                    ⏱ {{ $menit }}m
                </span>
            </div>

            @if($order->notes)
            <div class="text-xs bg-yellow-900/40 border border-yellow-700/30 text-yellow-300 px-3 py-2 rounded-lg mb-3">
                📝 {{ $order->notes }}
            </div>
            @endif

            <div class="space-y-1.5 mb-3">
                @foreach($order->items->whereNotIn('status', ['cancelled']) as $item)
                <div class="flex items-center gap-2 bg-gray-700/50 rounded-lg px-3 py-2">
                    <span class="text-2xl font-black w-8 text-center leading-none">{{ $item->quantity }}</span>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-sm truncate">{{ $item->product_name }}</div>
                        @if($item->notes)
                        <div class="text-xs text-yellow-300 mt-0.5">📝 {{ $item->notes }}</div>
                        @endif
                    </div>
                    @if($item->status === 'preparing')
                    <form method="POST" action="{{ route('kitchen.updateItem', $item) }}">
                        @csrf
                        <button type="submit"
                                class="px-3 py-1 bg-green-700 hover:bg-green-600 text-white text-xs rounded-lg font-bold transition whitespace-nowrap">
                            ✅ Selesai
                        </button>
                    </form>
                    @elseif($item->status === 'ready')
                    <span class="px-2 py-1 bg-green-900 text-green-400 text-xs rounded-lg font-semibold">✅ Siap</span>
                    @elseif($item->status === 'pending')
                    <form method="POST" action="{{ route('kitchen.updateItem', $item) }}">
                        @csrf
                        <button type="submit"
                                class="px-3 py-1 bg-yellow-600 hover:bg-yellow-500 text-white text-xs rounded-lg font-bold transition whitespace-nowrap">
                            🔥 Masak
                        </button>
                    </form>
                    @endif
                </div>
                @endforeach
            </div>

            {{-- Progress bar item --}}
            @php
                $activeItems = $order->items->whereNotIn('status', ['cancelled']);
                $readyItems  = $activeItems->whereIn('status', ['ready']);
                $pct = $activeItems->count() ? round($readyItems->count() / $activeItems->count() * 100) : 0;
            @endphp
            <div class="mb-3">
                <div class="flex justify-between text-xs text-gray-500 mb-1">
                    <span>Progress</span>
                    <span>{{ $readyItems->count() }}/{{ $activeItems->count() }} item siap</span>
                </div>
                <div class="w-full bg-gray-700 rounded-full h-2">
                    <div class="bg-green-500 h-2 rounded-full transition-all" style="width: {{ $pct }}%"></div>
                </div>
            </div>

            <form method="POST" action="{{ route('kitchen.orderReady', $order) }}">
                @csrf
                <button type="submit"
                        class="w-full py-2.5 bg-green-700 hover:bg-green-600 text-white text-sm font-black rounded-xl transition">
                    ✅ SEMUA SIAP
                </button>
            </form>
        </div>
        @empty
        <div class="text-center py-10 text-gray-700">
            <div class="text-4xl mb-2">🍳</div>
            <p class="text-sm">Tidak ada yang sedang dimasak</p>
        </div>
        @endforelse
    </div>

</div>
@endif

{{-- Auto refresh + jam --}}
<script>
    // Jam live
    function tick() {
        const el = document.getElementById('clock');
        if (el) el.textContent = new Date().toLocaleTimeString('id-ID');
    }
    tick();
    setInterval(tick, 1000);

    // Auto refresh halaman tiap 20 detik
    setTimeout(() => location.reload(), 20000);
</script>

</body>
</html>
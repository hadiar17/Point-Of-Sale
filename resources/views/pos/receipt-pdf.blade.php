<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: 'Courier New', Courier, monospace;
        font-size: 12px;
        width: 80mm;
        max-width: 80mm;
        color: #000;
        background: #fff;
    }
    .center { text-align: center; }
    .right  { text-align: right; }
    .bold   { font-weight: bold; }
    .line   { border-top: 1px dashed #000; margin: 6px 0; }
    .row    { display: flex; justify-content: space-between; margin: 2px 0; }
    .spacer { height: 5px; }
    h2      { font-size: 15px; font-weight: bold; }
    h4      { font-size: 11px; font-weight: normal; }
</style>
</head>
<body>

    {{-- Header Cafe --}}
    <div class="center">
        <h2>{{ \App\Models\Setting::getValue('cafe_name', 'Cafe Kita') }}</h2>
        <h4>{{ \App\Models\Setting::getValue('cafe_address', '') }}</h4>
        <h4>Telp: {{ \App\Models\Setting::getValue('cafe_phone', '-') }}</h4>
    </div>

    <div class="line"></div>

    {{-- Info Order --}}
    <div class="row">
        <span>No. Order</span>
        <span class="bold">{{ $order->order_number }}</span>
    </div>
    <div class="row">
        <span>Tanggal</span>
        {{-- FIX: cek paid_at dulu, fallback ke created_at --}}
        <span>{{ ($order->paid_at ?? $order->created_at)->format('d/m/Y H:i') }}</span>
    </div>
    <div class="row">
        <span>Kasir</span>
        <span>{{ $order->user->name ?? '-' }}</span>
    </div>
    @if($order->table)
    <div class="row">
        <span>Meja</span>
        <span>{{ $order->table->name }}</span>
    </div>
    @else
    <div class="row">
        <span>Tipe</span>
        <span>{{ strtoupper($order->type) }}</span>
    </div>
    @endif

    <div class="line"></div>

    {{-- Item Pesanan --}}
    @foreach($order->items->where('status', '!=', 'cancelled') as $item)
    <div>
        <div class="bold">{{ $item->quantity }}x {{ $item->product_name }}</div>
        <div class="row">
            <span>&nbsp;&nbsp;@ Rp {{ number_format($item->price, 0, ',', '.') }}</span>
            <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
        </div>
        @if($item->notes)
        <div>&nbsp;&nbsp;*{{ $item->notes }}</div>
        @endif
    </div>
    <div class="spacer"></div>
    @endforeach

    <div class="line"></div>

    {{-- Rincian Harga --}}
    <div class="row">
        <span>Subtotal</span>
        <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
    </div>
    @if($order->service_charge > 0)
    <div class="row">
        <span>Service ({{ \App\Models\Setting::getValue('service_charge', 5) }}%)</span>
        <span>Rp {{ number_format($order->service_charge, 0, ',', '.') }}</span>
    </div>
    @endif
    @if($order->tax_amount > 0)
    <div class="row">
        <span>Pajak ({{ \App\Models\Setting::getValue('tax_percentage', 11) }}%)</span>
        <span>Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span>
    </div>
    @endif
    @if($order->discount_amount > 0)
    <div class="row">
        <span>Diskon</span>
        <span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
    </div>
    @endif

    <div class="line"></div>

    {{-- Total --}}
    <div class="row bold" style="font-size:13px;">
        <span>TOTAL</span>
        <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
    </div>

    @if($order->payment_method)
    <div class="row">
        <span>{{ strtoupper($order->payment_method) }}</span>
        <span>Rp {{ number_format($order->paid_amount ?? $order->total_amount, 0, ',', '.') }}</span>
    </div>
    @endif
    @if(($order->change_amount ?? 0) > 0)
    <div class="row">
        <span>Kembalian</span>
        <span>Rp {{ number_format($order->change_amount, 0, ',', '.') }}</span>
    </div>
    @endif

    <div class="line"></div>

    {{-- Footer --}}
    <div class="center spacer">
        <p>{{ \App\Models\Setting::getValue('receipt_footer', 'Terima kasih telah berkunjung!') }}</p>
        <p style="margin-top:4px;font-size:10px;color:#666;">
            Status: {{ strtoupper($order->status) }}
        </p>
    </div>

</body>
</html>
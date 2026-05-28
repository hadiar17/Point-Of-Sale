{{-- =====================================================
     resources/views/reports/products.blade.php
     ===================================================== --}}
@extends('layouts.app')
@section('title', 'Laporan Produk Terlaris')
@section('page-title', 'Laporan Produk Terlaris')

@section('content')
<form method="GET" class="flex flex-wrap gap-3 mb-6 bg-white border rounded-xl p-4 items-end">
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
        <input type="date" name="start_date" value="{{ $startDate }}" class="border rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
        <input type="date" name="end_date" value="{{ $endDate }}" class="border rounded-lg px-3 py-2 text-sm">
    </div>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg">Tampilkan</button>
    <div class="flex gap-2">
        @foreach([
            ['Hari ini',  today()->format('Y-m-d'), today()->format('Y-m-d')],
            ['7 Hari',    today()->subDays(6)->format('Y-m-d'), today()->format('Y-m-d')],
            ['Bulan Ini', today()->startOfMonth()->format('Y-m-d'), today()->format('Y-m-d')],
        ] as [$label, $s, $e])
        <a href="{{ route('reports.products', ['start_date'=>$s,'end_date'=>$e]) }}"
           class="px-3 py-2 text-xs border rounded-lg hover:bg-gray-100 text-gray-600
                  {{ $startDate===$s && $endDate===$e ? 'bg-blue-50 border-blue-300 text-blue-700' : '' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>
</form>

<div class="bg-white rounded-xl border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-center px-4 py-2 font-medium text-gray-600 w-10">#</th>
                <th class="text-left px-4 py-2 font-medium text-gray-600">Nama Produk</th>
                <th class="text-center px-4 py-2 font-medium text-gray-600">Qty Terjual</th>
                <th class="text-right px-4 py-2 font-medium text-gray-600">Harga Rata-rata</th>
                <th class="text-right px-4 py-2 font-medium text-gray-600">Total Pendapatan</th>
                <th class="text-center px-4 py-2 font-medium text-gray-600">% Kontribusi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @php $grandTotal = $products->sum('total_revenue'); @endphp
            @forelse($products as $i => $product)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 text-center text-gray-400">{{ $products->firstItem() + $i }}</td>
                <td class="px-4 py-2 font-medium text-gray-800">{{ $product->product_name }}</td>
                <td class="px-4 py-2 text-center">
                    <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs font-medium">
                        {{ number_format($product->total_qty) }}
                    </span>
                </td>
                <td class="px-4 py-2 text-right text-gray-600">Rp {{ number_format($product->avg_price,0,',','.') }}</td>
                <td class="px-4 py-2 text-right font-semibold">Rp {{ number_format($product->total_revenue,0,',','.') }}</td>
                <td class="px-4 py-2 text-center">
                    @php $pct = $grandTotal > 0 ? ($product->total_revenue / $grandTotal * 100) : 0; @endphp
                    <div class="flex items-center gap-2">
                        <div class="flex-1 bg-gray-100 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: {{ min($pct, 100) }}%"></div>
                        </div>
                        <span class="text-xs text-gray-500 w-10 text-right">{{ number_format($pct,1) }}%</span>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-400">Tidak ada data.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t">{{ $products->links() }}</div>
</div>
@endsection
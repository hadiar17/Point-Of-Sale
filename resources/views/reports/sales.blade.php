@extends('layouts.app')
@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')
{{-- Filter Tanggal --}}
<form method="GET" class="flex flex-wrap gap-3 mb-6 bg-white border rounded-xl p-4 items-end">
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
        <input type="date" name="start_date" value="{{ $startDate }}"
               class="border rounded-lg px-3 py-2 text-sm">
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
        <input type="date" name="end_date" value="{{ $endDate }}"
               class="border rounded-lg px-3 py-2 text-sm">
    </div>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg">Tampilkan</button>
    {{-- Shortcut periode --}}
    <div class="flex gap-2">
        @foreach([
            ['Hari ini',     today()->format('Y-m-d'),                    today()->format('Y-m-d')],
            ['7 Hari',       today()->subDays(6)->format('Y-m-d'),        today()->format('Y-m-d')],
            ['Bulan Ini',    today()->startOfMonth()->format('Y-m-d'),    today()->format('Y-m-d')],
            ['Bulan Lalu',   today()->subMonth()->startOfMonth()->format('Y-m-d'), today()->subMonth()->endOfMonth()->format('Y-m-d')],
        ] as [$label, $s, $e])
        <a href="{{ route('reports.sales', ['start_date'=>$s,'end_date'=>$e]) }}"
           class="px-3 py-2 text-xs border rounded-lg hover:bg-gray-100 text-gray-600
                  {{ $startDate===$s && $endDate===$e ? 'bg-blue-50 border-blue-300 text-blue-700' : '' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>
</form>

{{-- Kartu Summary --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border p-4">
        <div class="text-xs text-gray-500 mb-1">Total Pendapatan</div>
        <div class="text-xl font-bold text-gray-900">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-xl border p-4">
        <div class="text-xs text-gray-500 mb-1">Jumlah Transaksi</div>
        <div class="text-xl font-bold text-blue-600">{{ number_format($summary['total_orders']) }}</div>
    </div>
    <div class="bg-white rounded-xl border p-4">
        <div class="text-xs text-gray-500 mb-1">Rata-rata per Order</div>
        <div class="text-xl font-bold text-green-600">Rp {{ number_format($summary['avg_order'], 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-xl border p-4">
        <div class="text-xs text-gray-500 mb-1">Total Pajak</div>
        <div class="text-xl font-bold text-orange-500">Rp {{ number_format($summary['total_tax'], 0, ',', '.') }}</div>
    </div>
</div>

{{-- Tabel per Hari --}}
<div class="bg-white rounded-xl border overflow-hidden">
    <div class="px-4 py-3 border-b flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">Rincian per Hari</h3>
            <div>
            <a href="{{ route('reports.export', ['type'=>'sales','start_date'=>$startDate,'end_date'=>$endDate]) }}"
            class="px-2 py-1 text-sm bg-green-600 text-white rounded hover:underline">📥 Export</a>
            <a href="{{ route('reports.full', ['start_date'=>$startDate,'end_date'=>$endDate]) }}"
            class="px-2 py-1 bg-blue-600 text-white rounded text-sm">📥 Export Detail</a>
        </div>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-4 py-2 font-medium text-gray-600">Tanggal</th>
                <th class="text-center px-4 py-2 font-medium text-gray-600">Transaksi</th>
                <th class="text-right px-4 py-2 font-medium text-gray-600">Subtotal</th>
                <th class="text-right px-4 py-2 font-medium text-gray-600">Service</th>
                <th class="text-right px-4 py-2 font-medium text-gray-600">Pajak</th>
                <th class="text-right px-4 py-2 font-medium text-gray-600">Diskon</th>
                <th class="text-right px-4 py-2 font-medium text-gray-600 text-blue-600">Total</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($orders as $row)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2">
                    {{ \Carbon\Carbon::parse($row->date)->translatedFormat('l, d M Y') }}
                </td>
                <td class="px-4 py-2 text-center">{{ $row->total_orders }}</td>
                <td class="px-4 py-2 text-right text-gray-600">Rp {{ number_format($row->subtotal,0,',','.') }}</td>
                <td class="px-4 py-2 text-right text-gray-600">Rp {{ number_format($row->service_charge,0,',','.') }}</td>
                <td class="px-4 py-2 text-right text-gray-600">Rp {{ number_format($row->tax,0,',','.') }}</td>
                <td class="px-4 py-2 text-right text-green-600">
                    @if($row->discount > 0) −Rp {{ number_format($row->discount,0,',','.') }} @else − @endif
                </td>
                <td class="px-4 py-2 text-right font-semibold text-blue-600">
                    Rp {{ number_format($row->total,0,',','.') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-gray-400">Tidak ada data untuk periode ini.</td>
            </tr>
            @endforelse
        </tbody>
        @if($orders->count())
        <tfoot class="bg-gray-50 border-t-2 font-semibold text-sm">
            <tr>
                <td class="px-4 py-2 text-gray-700">TOTAL</td>
                <td class="px-4 py-2 text-center">{{ $summary['total_orders'] }}</td>
                <td colspan="4" class="px-4 py-2"></td>
                <td class="px-4 py-2 text-right text-blue-600">
                    Rp {{ number_format($summary['total_revenue'],0,',','.') }}
                </td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>
@endsection
<h2>LAPORAN PENJUALAN</h2>
<p>{{ $startDate }} - {{ $endDate }}</p>

<hr>

<h3>SUMMARY</h3>
<ul>
    <li>Total Order: {{ $summary['total_orders'] }}</li>
    <li>Total Revenue: Rp {{ number_format($summary['total_revenue'],0,',','.') }}</li>
    <li>Rata-rata Order: Rp {{ number_format($summary['avg_order'],0,',','.') }}</li>
</ul>

<hr>

<h3>PENJUALAN HARIAN</h3>
<table border="1" width="100%">
<tr><th>Tanggal</th><th>Total</th></tr>
@foreach($sales as $s)
<tr>
<td>{{ $s->date }}</td>
<td>{{ number_format($s->total,0,',','.') }}</td>
</tr>
@endforeach
</table>

<hr>

<h3>PRODUK TERLARIS</h3>
<table border="1" width="100%">
<tr><th>Produk</th><th>Qty</th><th>Total</th></tr>
@foreach($products as $p)
<tr>
<td>{{ $p->product_name }}</td>
<td>{{ $p->qty }}</td>
<td>{{ number_format($p->total,0,',','.') }}</td>
</tr>
@endforeach
</table>

<hr>

<h3>METODE PEMBAYARAN</h3>
<ul>
@foreach($payments as $method => $total)
<li>{{ strtoupper($method) }}: Rp {{ number_format($total,0,',','.') }}</li>
@endforeach
</ul>
<h2>Laporan Penjualan</h2>
<p>{{ $startDate }} - {{ $endDate }}</p>

<table border="1" width="100%" cellspacing="0" cellpadding="5">
    <tr>
        <th>No</th>
        <th>Order</th>
        <th>Total</th>
        <th>Tanggal</th>
    </tr>

    @foreach($orders as $i => $order)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $order->order_number }}</td>
        <td>{{ number_format($order->total_amount,0,',','.') }}</td>
        <td>{{ $order->paid_at }}</td>
    </tr>
    @endforeach
</table>
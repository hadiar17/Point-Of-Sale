<?php
// app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $startDate = $request->get('start_date', today()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', today()->format('Y-m-d'));

        $orders = Order::where('status', 'paid')
            ->whereBetween(DB::raw('DATE(paid_at)'), [$startDate, $endDate])
            ->selectRaw('
                DATE(paid_at) as date,
                COUNT(*) as total_orders,
                SUM(subtotal) as subtotal,
                SUM(tax_amount) as tax,
                SUM(service_charge) as service_charge,
                SUM(discount_amount) as discount,
                SUM(total_amount) as total
            ')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $summary = [
            'total_orders'  => $orders->sum('total_orders'),
            'total_revenue' => $orders->sum('total'),
            'total_tax'     => $orders->sum('tax'),
            'avg_order'     => $orders->count() ? $orders->sum('total') / $orders->sum('total_orders') : 0,
        ];

        return view('reports.sales', compact('orders', 'summary', 'startDate', 'endDate'));
    }

    public function products(Request $request)
    {
        $startDate = $request->get('start_date', today()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', today()->format('Y-m-d'));

        $products = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'paid')
            ->whereBetween(DB::raw('DATE(orders.paid_at)'), [$startDate, $endDate])
            ->selectRaw('
                order_items.product_name,
                SUM(order_items.quantity) as total_qty,
                AVG(order_items.price) as avg_price,
                SUM(order_items.subtotal) as total_revenue
            ')
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_qty')
            ->paginate(20);

        return view('reports.products', compact('products', 'startDate', 'endDate'));
    }

    public function daily(Request $request)
    {
        $date = $request->get('date', today()->format('Y-m-d'));

        $orders = Order::with(['table', 'items', 'payment', 'user'])
            ->where('status', 'paid')
            ->whereDate('paid_at', $date)
            ->get();

        $summary = [
            'total'      => $orders->sum('total_amount'),
            'count'      => $orders->count(),
            'by_method'  => $orders->groupBy('payment_method')->map->sum('total_amount'),
        ];

        return view('reports.daily', compact('orders', 'summary', 'date'));
    }

    public function export(Request $request)
    {
        $startDate = $request->get('start_date', today()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', today()->format('Y-m-d'));

        $orders = Order::where('status', 'paid')
            ->whereBetween(DB::raw('DATE(paid_at)'), [$startDate, $endDate])
            ->get();

        $pdf = Pdf::loadView('reports.export', compact('orders', 'startDate', 'endDate'));

        return $pdf->download('laporan-penjualan.pdf');
    }

    public function fullReport(Request $request)
    {
        $startDate = $request->get('start_date', today()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', today()->format('Y-m-d'));

        // 🔥 Orders
        $orders = Order::where('status', 'paid')
            ->whereBetween(DB::raw('DATE(paid_at)'), [$startDate, $endDate])
            ->get();

        // 🔥 Summary
        $summary = [
            'total_orders'  => $orders->count(),
            'total_revenue' => $orders->sum('total_amount'),
            'total_tax'     => $orders->sum('tax_amount'),
            'total_service' => $orders->sum('service_charge'),
            'avg_order'     => $orders->count() ? $orders->avg('total_amount') : 0,
        ];

        // 🔥 Sales per day
        $sales = Order::where('status', 'paid')
            ->whereBetween(DB::raw('DATE(paid_at)'), [$startDate, $endDate])
            ->selectRaw('DATE(paid_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->get();

        // 🔥 Top products
        // 🔥 Top products
        $products = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'paid')
            ->whereBetween(DB::raw('DATE(orders.paid_at)'), [$startDate, $endDate])
            ->selectRaw('
                order_items.product_name,
                SUM(order_items.quantity) as qty,
                SUM(order_items.subtotal) as total
            ')
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        // 🔥 Payment methods
        $payments = $orders->groupBy('payment_method')
            ->map->sum('total_amount');

        $pdf = Pdf::loadView('reports.full', compact(
            'summary',
            'sales',
            'products',
            'payments',
            'orders',
            'startDate',
            'endDate'
        ));

        return $pdf->download('laporan-lengkap.pdf');
    }
}
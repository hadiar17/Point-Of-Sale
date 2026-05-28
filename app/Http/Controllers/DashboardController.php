<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\{Order, Product, Table, User};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Jika dapur, redirect ke kitchen
        if ($user->hasRole('dapur')) {
            return redirect()->route('kitchen.index');
        }

        $today = today();

        $stats = [
            'today_revenue'    => Order::whereDate('paid_at', $today)
                ->where('status', 'paid')
                ->sum('total_amount'),

            'today_orders'     => Order::whereDate('created_at', $today)->count(),

            'pending_orders'   => Order::whereIn('status', ['pending', 'confirmed', 'preparing'])
                ->count(),

            'available_tables' => Table::where('status', 'available')
                ->where('is_active', true)
                ->count(),

            'total_tables'     => Table::where('is_active', true)->count(),
        ];

        // Penjualan 7 hari terakhir
        $salesChart = Order::where('status', 'paid')
            ->where('paid_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(paid_at) as date, SUM(total_amount) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Menu terlaris hari ini
        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereDate('orders.paid_at', $today)
            ->where('orders.status', 'paid')
            ->selectRaw('product_name, SUM(order_items.quantity) as total_qty, SUM(order_items.subtotal) as total_revenue')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Order aktif terbaru
        $recentOrders = Order::with(['table', 'user', 'items'])
            ->whereIn('status', ['pending', 'confirmed', 'preparing', 'ready', 'served'])
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard', compact('stats', 'salesChart', 'topProducts', 'recentOrders'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\{Order, OrderItem};

class KitchenController extends Controller
{
    public function index()
    {
        // ✅ Ambil semua order yang perlu diproses dapur
        $allActive = Order::with(['table', 'items.product'])
            ->whereIn('status', ['confirmed', 'preparing'])
            ->orderBy('created_at')   // urut dari yang paling lama (prioritas)
            ->get();

        $newOrders       = $allActive->where('status', 'confirmed');
        $preparingOrders = $allActive->where('status', 'preparing');

        return view('kitchen.index', compact('newOrders', 'preparingOrders'));
    }

    public function updateItemStatus(OrderItem $item)
    {
        $transitions = [
            'pending'   => 'preparing',
            'preparing' => 'ready',
        ];

        if (!isset($transitions[$item->status])) {
            return back()->with('error', 'Status item tidak bisa diubah lagi.');
        }

        $item->update(['status' => $transitions[$item->status]]);

        $order = $item->order()->with('items')->first();

        // Jika ada item yang mulai dimasak, order jadi 'preparing'
        if ($order->status === 'confirmed' && $order->items->contains('status', 'preparing')) {
            $order->update(['status' => 'preparing']);
        }

        // Jika SEMUA item sudah ready (kecuali cancelled), order jadi 'ready'
        $activeItems = $order->items->whereNotIn('status', ['cancelled']);
        if ($activeItems->count() > 0 && $activeItems->every(fn($i) => $i->status === 'ready')) {
            $order->update(['status' => 'ready']);
        }

        return back()->with('success', 'Status item diperbarui.');
    }

    public function orderReady(Order $order)
    {
        // Tandai semua item aktif jadi ready
        $order->items()
            ->whereNotIn('status', ['cancelled', 'served'])
            ->update(['status' => 'ready']);

        $order->update(['status' => 'ready']);

        return back()->with('success', 'Order ' . $order->order_number . ' siap disajikan!');
    }
}
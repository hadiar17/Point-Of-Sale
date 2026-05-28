<?php

namespace App\Http\Controllers;

use App\Models\{Order, OrderItem, Product, Table};
use Auth;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['table', 'user', 'items']);

        if (!Auth::user()->hasPermissionTo('view all orders')) {
            $query->where('user_id', Auth::id());
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('table', fn($t) => $t->where('name', 'like', '%' . $request->search . '%'));
            });
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        $orders = $query->latest()->paginate(20)->withQueryString();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $tables     = Table::active()->where('status', 'available')->get();
        $categories = \App\Models\Category::active()
            ->with(['products' => fn($q) => $q->available()])
            ->get();

        return view('orders.create', compact('tables', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id'           => 'nullable|exists:tables,id',
            'type'               => 'required|in:dine_in,takeaway,delivery',
            'notes'              => 'nullable|string|max:500',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.notes'      => 'nullable|string',
        ]);

        // ✅ LANGSUNG "confirmed" agar order segera masuk tampilan dapur
        $order = Order::create([
            'table_id' => $validated['table_id'] ?? null,
            'user_id'  => Auth::id(),
            'type'     => $validated['type'],
            'notes'    => $validated['notes'] ?? null,
            'status'   => 'confirmed',   // <— bukan 'pending' lagi
        ]);

        foreach ($validated['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);
            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $product->id,
                'product_name' => $product->name,
                'price'        => $product->price,
                'quantity'     => $item['quantity'],
                'subtotal'     => $product->price * $item['quantity'],
                'notes'        => $item['notes'] ?? null,
                'status'       => 'pending',
            ]);
        }

        $order->recalculate();

        if ($order->table_id) {
            Table::find($order->table_id)->update(['status' => 'occupied']);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order ' . $order->order_number . ' berhasil dibuat dan dikirim ke dapur!');
    }

    public function show(Order $order)
    {
        $order->load(['table', 'user', 'items.product', 'payment']);
        return view('orders.show', compact('order'));
    }

    // ✅ Tambahan: kasir bisa manual confirm order yang masih pending
    public function confirm(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->with('error', 'Order sudah tidak dalam status pending.');
        }
        $order->update(['status' => 'confirmed']);
        return back()->with('success', 'Order ' . $order->order_number . ' dikirim ke dapur.');
    }

    public function addItem(Request $request, Order $order)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'notes'      => 'nullable|string|max:200',
        ]);

        $product = Product::findOrFail($request->product_id);

        $existing = $order->items()
            ->where('product_id', $product->id)
            ->where('notes', $request->notes ?? null)
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            $newQty = $existing->quantity + $request->quantity;
            $existing->update([
                'quantity' => $newQty,
                'subtotal' => $existing->price * $newQty,
            ]);
        } else {
            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $product->id,
                'product_name' => $product->name,
                'price'        => $product->price,
                'quantity'     => $request->quantity,
                'subtotal'     => $product->price * $request->quantity,
                'notes'        => $request->notes,
                'status'       => 'pending',
            ]);
        }

        $order->recalculate();

        // Jika order sudah confirmed/preparing, pastikan item baru ikut diproses dapur
        // dengan cara order tetap di status lama (item baru statusnya pending = antrian baru di dapur)

        return back()->with('success', $product->name . ' ditambahkan.');
    }

    public function removeItem(Order $order, OrderItem $item)
    {
        if ($item->status !== 'pending') {
            return back()->with('error', 'Item yang sudah diproses tidak bisa dihapus.');
        }
        $item->delete();
        $order->recalculate();
        return back()->with('success', 'Item dihapus.');
    }

    public function cancel(Order $order)
    {
        if (!in_array($order->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Order tidak bisa dibatalkan — sudah dalam status: ' . $order->status);
        }

        $order->update(['status' => 'cancelled']);
        $order->items()->whereIn('status', ['pending'])->update(['status' => 'cancelled']);

        if ($order->table_id) {
            $hasOther = Order::where('table_id', $order->table_id)
                ->where('id', '!=', $order->id)
                ->whereNotIn('status', ['paid', 'cancelled'])
                ->exists();

            if (!$hasOther) {
                Table::find($order->table_id)->update(['status' => 'available']);
            }
        }

        return back()->with('success', 'Order ' . $order->order_number . ' dibatalkan.');
    }

    public function markServed(Order $order)
    {
        if ($order->status !== 'ready') {
            return back()->with('error', 'Order hanya bisa di-served jika statusnya sudah ready.');
        }
 
        $order->update(['status' => 'served']);
        $order->items()
            ->whereNotIn('status', ['cancelled'])
            ->update(['status' => 'served']);
 
        return back()->with('success', 'Order ' . $order->order_number . ' sudah diantarkan ke meja.');
    }

    public function apiPending()
    {
        return response()->json(
            Order::with(['table', 'items'])
                ->whereIn('status', ['pending', 'confirmed', 'preparing'])
                ->latest()->get()
        );
    }
}
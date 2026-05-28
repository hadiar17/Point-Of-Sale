<?php

namespace App\Http\Controllers;

use App\Models\{Order, Payment, Table};
use Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    /**
     * Daftar order yang siap dibayar (status = served)
     * Alur: confirmed → preparing → ready → served → paid
     */
    public function index()
    {
        $orders = Order::with(['table', 'items'])
            ->where('status', 'served')   // ✅ hanya served, bukan ready lagi
            ->orderBy('updated_at')        // yang paling lama served tampil duluan
            ->get();

        return view('pos.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Boleh lihat detail order apapun statusnya (untuk kasir cek manual)
        $order->load(['table', 'items.product']);
        return view('pos.show', compact('order'));
    }

    public function process(Request $request, Order $order)
    {
        // Validasi: hanya order served yang boleh dibayar
        if (!in_array($order->status, ['served', 'ready'])) {
            return back()->with('error', 'Order belum bisa dibayar. Status saat ini: ' . $order->status);
        }

        $request->validate([
            'payment_method'   => 'required|in:cash,transfer,qris,debit,kredit',
            'paid_amount'      => 'required|numeric|min:' . $order->total_amount,
            'reference_number' => 'nullable|string|max:100',
        ]);

        $change = $request->paid_amount - $order->total_amount;

        Payment::create([
            'order_id'         => $order->id,
            'user_id'          => Auth::id(),
            'payment_method'   => $request->payment_method,
            'amount'           => $order->total_amount,
            'paid_amount'      => $request->paid_amount,
            'change_amount'    => $change,
            'reference_number' => $request->reference_number,
        ]);

        $order->update([
            'status'         => 'paid',
            'payment_method' => $request->payment_method,
            'paid_amount'    => $request->paid_amount,
            'change_amount'  => $change,
            'paid_at'        => now(),
        ]);

        // Bebaskan meja
        if ($order->table_id) {
            $hasOther = Order::where('table_id', $order->table_id)
                ->where('id', '!=', $order->id)
                ->whereNotIn('status', ['paid', 'cancelled'])
                ->exists();

            if (!$hasOther) {
                Table::find($order->table_id)->update(['status' => 'available']);
            }
        }

        return redirect()->route('pos.receipt', $order)
            ->with('success', 'Pembayaran berhasil!');
    }

    public function receipt(Order $order)
    {
        $order->load(['table', 'items', 'payment', 'user']);
        return view('pos.receipt', compact('order'));
    }

    public function print(Order $order)
    {
        $order->load(['table', 'items', 'payment', 'user']);

        $pdf = Pdf::loadView('pos.receipt-pdf', compact('order'))
            ->setPaper([0, 0, 226.77, 800], 'portrait'); // 80mm thermal

        return $pdf->stream('struk-' . $order->order_number . '.pdf');
    }
}
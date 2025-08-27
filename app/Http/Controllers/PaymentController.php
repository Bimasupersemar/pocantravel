<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /**
     * Show payment form.
     */
public function create($order_id)
{
    $order = Order::with(['schedule.route','schedule.bus'])->findOrFail($order_id);
    return view('payments.create', compact('order'));
}

    /**
     * Store payment data.
     */
    public function store(Request $request, $order_id) 
{
    $request->validate([
        'payment_method' => 'required|in:transfer,ewallet',
    ]);

    // Ambil order beserta schedule & route untuk harga
    $order = Order::with(['schedule.route'])->findOrFail($order_id);

    // Simpan data pembayaran
    Payment::create([
        'order_id'       => $order->id,
        'payment_method' => $request->payment_method,
        'payment_status' => 'paid',
        'amount' => $order->schedule->routeBus ? $order->schedule->routeBus->price : 0,
        'payment_date'   => now(),
        'transaction_id' => Str::uuid(), // auto generate id unik
    ]);

    // Update status order jadi confirmed
    $order->update(['status' => 'confirmed']);

    return redirect()->route('orders.index')
                     ->with('success', 'Pembayaran berhasil dan pesanan dikonfirmasi.');
}

}

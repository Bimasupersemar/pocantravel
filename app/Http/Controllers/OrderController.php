<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Schedules;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of schedules for users.
     */
   public function index()
{
    // Ambil hanya order milik user yang sedang login
    $orders = Order::where('user_id', auth()->id())
                 ->with(['schedule.bus', 'schedule.route'])
                 ->orderBy('created_at', 'desc')
                 ->get();
    
    return view('orders.index', compact('orders'));
}

    public function adminIndex()
    {
        $orders = Order::with(['user', 'schedule.bus', 'schedule.route'])->get();

        $totalTickets = $orders->count();
        $confirmedTickets = $orders->where('status', 'confirmed')->count();
        $pendingTickets = $orders->where('status', 'pending')->count();
        $totalRevenue = Payment::where('payment_status','success')->sum('amount');

        return view('admin.dashboard', compact(
            'orders','totalTickets','confirmedTickets','pendingTickets','totalRevenue'
        ));
    }

    /**
     * Show the form for creating a new order.
     */
  public function create($schedule_id)
{
    $schedule = Schedules::with(['bus', 'route'])->findOrFail($schedule_id);
    return view('orders.create', compact('schedule'));
}

    /**
     * Store a newly created order.
     */
   public function store(Request $request)
{
    $request->validate([
        'seat_number' => 'required|numeric|min:1',
        'schedule_id' => 'required|exists:schedules,id',
    ]);

    // buat pesanan
    $order = Order::create([
        'user_id'     => Auth::id(), // ambil dari user yang login
        'schedule_id' => $request->schedule_id,
        'seat_number' => $request->seat_number,
        'total_amount' => $request->total_amount,
        'status'      => 'confirmed',
    ]);

    return redirect()->route('payments.create', $order->id)
                     ->with('success', 'Pesanan dibuat! Silakan lakukan pembayaran.');
}
    /**
     * User: lihat pesanan saya
     */
    public function Orders()
    {
        $orders = Order::with(['schedule.bus', 'schedule.route', 'payment'])
                        ->where('user_id', Auth::id())
                        ->get();

        return view('admin.orders', compact('orders'));
    }

    public function show(Order $order) {}
    public function edit(Order $order) {}
    public function update(Request $request, Order $order) {}
    public function destroy(Order $order) {}
}

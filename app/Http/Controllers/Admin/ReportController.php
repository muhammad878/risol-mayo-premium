<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\OrganizerController;
use App\Models\Event;
use App\Models\Order;
use App\Models\Payment;
use App\Exports\TransactionsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function transactions(Request $request)
    {
        $query = Order::with(['user', 'event.user', 'payment'])
            ->select([
                'orders.*',
                DB::raw('(SELECT COALESCE(SUM(quantity), 0) FROM order_items WHERE order_items.order_id = orders.id) as item_qty'),
                DB::raw('(SELECT COALESCE(SUM(subtotal), 0) FROM order_items WHERE order_items.order_id = orders.id) as items_subtotal'),
                DB::raw('(SELECT COALESCE(SUM(subtotal * 0.1), 0) FROM order_items WHERE order_items.order_id = orders.id) as commission_amount'),
            ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('event')) {
            $query->where('event_id', $request->event);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $statsQuery = clone $query;
        $totalTransactions = (clone $statsQuery)->count();
        $totalRevenue = (clone $statsQuery)->sum('total_amount');
        $totalCommission = (clone $statsQuery)->get()->sum('commission_amount');

        $events = Event::select('id', 'title as name')->orderBy('title')->get();

        $transactions = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.reports.transactions', compact(
            'transactions',
            'events',
            'totalTransactions',
            'totalRevenue',
            'totalCommission'
        ));
    }

    public function orderDetail(Order $order)
    {
        $order->load(['user', 'event.user', 'items.ticket', 'payment']);
        $delivery = OrganizerController::parseDeliveryNotes($order->notes);

        $items = $order->items->map(function ($item) {
            return [
                'name' => $item->ticket->ticket_type ?? 'Paket',
                'quantity' => $item->quantity,
                'price' => (float) $item->price,
                'subtotal' => (float) ($item->subtotal ?? ($item->price * $item->quantity)),
            ];
        });

        return response()->json([
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'created_at' => $order->created_at,
                'payment_status' => $order->payment_status,
                'status' => $order->status,
                'payment_method' => $order->payment_method,
                'total_amount' => (float) $order->total_amount,
                'items_subtotal' => (float) ($order->items_subtotal ?? $items->sum('subtotal')),
            ],
            'menu' => $order->event->title ?? '-',
            'seller' => $order->event->user->name ?? '-',
            'customer' => [
                'account_name' => $order->user->name ?? '-',
                'account_email' => $order->user->email ?? '-',
                'name' => $delivery['buyer_name'] ?? ($order->user->name ?? '-'),
                'phone' => $delivery['buyer_phone'] ?? '-',
                'address' => $delivery['delivery_address'] ?? '-',
                'address_notes' => $delivery['address_notes'] ?? '',
                'maps_link' => $delivery['maps_link'] ?? '',
            ],
            'items' => $items,
            'payment' => $order->payment ? [
                'status' => $order->payment->status,
                'proof_of_payment' => $order->payment->proof_of_payment,
                'paid_at' => $order->payment->paid_at,
            ] : null,
        ]);
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,processing,paid,failed,cancelled',
        ]);

        $order->payment_status = $validated['payment_status'];
        if ($validated['payment_status'] === 'paid') {
            $order->status = 'completed';
        } elseif (in_array($validated['payment_status'], ['failed', 'cancelled'], true)) {
            $order->status = $validated['payment_status'];
        } else {
            $order->status = 'pending';
        }
        $order->save();

        if ($order->payment) {
            $order->payment->status = $validated['payment_status'] === 'paid' ? 'completed' : $validated['payment_status'];
            if ($validated['payment_status'] === 'paid') {
                $order->payment->paid_at = now();
            }
            $order->payment->save();
        } elseif ($validated['payment_status'] === 'paid') {
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $order->payment_method ?? 'cod',
                'status' => 'completed',
                'paid_at' => now(),
                'notes' => 'Dikonfirmasi oleh admin',
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Status pembayaran berhasil diperbarui.',
                'payment_status' => $order->payment_status,
            ]);
        }

        return back()->with('success', 'Status pembayaran pesanan #' . ($order->order_number ?? $order->id) . ' diperbarui.');
    }

    public function export()
    {
        return Excel::download(new TransactionsExport, 'laporan-transaksi.xlsx');
    }
}

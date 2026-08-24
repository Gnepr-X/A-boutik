<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::withCount('items')->with('payment');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $request->search . '%');
            });
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        $statusCounts = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'items.variant', 'payment.validator');

        return view('admin.orders.show', compact('order'));
    }

    public function validatePayment(Order $order, WhatsappService $whatsapp)
    {
        abort_unless($order->status === 'awaiting_validation', 404);
        abort_unless($order->payment, 404);

        DB::transaction(function () use ($order) {
            $order->payment->update([
                'status' => 'validated',
                'validated_by' => auth('admin')->id(),
                'validated_at' => now(),
            ]);

            $order->update(['status' => 'confirmed']);
        });

        $whatsapp->notifyCustomerOrderConfirmed($order);

        return back()->with('success', 'Paiement validé. La commande est confirmée.');
    }

    public function rejectPayment(Request $request, Order $order, WhatsappService $whatsapp)
    {
        abort_unless($order->status === 'awaiting_validation', 404);
        abort_unless($order->payment, 404);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $order->payment->update([
                'status' => 'rejected',
                'validated_by' => auth('admin')->id(),
                'validated_at' => now(),
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            $order->update(['status' => 'rejected']);

            // Restauration du stock réservé, puisque le paiement n'a finalement pas abouti
            foreach ($order->items as $item) {
                if ($item->product_variant_id) {
                    $item->variant?->increment('stock', $item->quantity);
                } else {
                    $item->product?->increment('stock', $item->quantity);
                }
            }
        });

        $whatsapp->notifyCustomerPaymentRejected($order);

        return back()->with('success', 'Paiement rejeté. Le client peut renvoyer une preuve.');
    }

    public function updateStatus(Request $request, Order $order, WhatsappService $whatsapp)
    {
        abort_unless($order->status === 'confirmed', 404, 'Seule une commande confirmée peut changer de statut logistique.');

        $validated = $request->validate([
            'status' => ['required', 'in:shipped,delivered'],
        ]);

        $order->update(['status' => $validated['status']]);

        $whatsapp->notifyCustomerOrderStatusUpdated($order);

        return back()->with('success', 'Statut de la commande mis à jour.');
    }

    public function cancel(Order $order)
    {
        abort_if(in_array($order->status, ['delivered', 'cancelled']), 404);

        DB::transaction(function () use ($order) {
            // Si le stock avait été réservé (commande pas encore rejetée), on le restaure
            if (in_array($order->status, ['pending', 'awaiting_validation', 'confirmed'])) {
                foreach ($order->items as $item) {
                    if ($item->product_variant_id) {
                        $item->variant?->increment('stock', $item->quantity);
                    } else {
                        $item->product?->increment('stock', $item->quantity);
                    }
                }
            }

            $order->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Commande annulée, stock restauré.');
    }
}
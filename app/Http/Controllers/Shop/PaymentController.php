<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Services\WhatsappService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show(Order $order)
    {
        // Sécurité : on ne montre la page de paiement que si la commande est en attente
        abort_unless(in_array($order->status, ['pending', 'rejected']), 404);

        $order->load('payment');
        $categories = Category::where('is_active', true)->orderBy('position')->get();

        return view('shop.payment', compact('order', 'categories'));
    }

    public function store(Request $request, Order $order, WhatsappService $whatsapp)
    {
        abort_unless(in_array($order->status, ['pending', 'rejected']), 404);

        // $validated = $request->validate([
        //     'proof_image' => ['required', 'image', 'max:4096'],
        //     'wave_reference' => ['nullable', 'string', 'max:100'],
        // ]);

        $validated = $request->validate([
            'proof_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'wave_reference' => ['nullable', 'string', 'max:100'],
        ]);

        $filename = uniqid('proof_') . '.' . $request->file('proof_image')->getClientOriginalExtension();
        $request->file('proof_image')->move(public_path('uploads/payment_proofs'), $filename);

        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'proof_image' => 'uploads/payment_proofs/' . $filename,
                'wave_reference' => $validated['wave_reference'] ?? null,
                'status' => 'pending',
                'validated_by' => null,
                'validated_at' => null,
                'rejection_reason' => null,
            ]
        );

        $order->update(['status' => 'awaiting_validation']);

        // Notification WhatsApp à l'admin (implémentation complète à l'étape 8)
        $whatsapp->notifyAdminNewPaymentProof($order);

        return redirect()->route('shop.order.confirmation', $order->order_number)
            ->with('success', 'Preuve de paiement envoyée. Votre commande sera validée sous peu.');
    }
}
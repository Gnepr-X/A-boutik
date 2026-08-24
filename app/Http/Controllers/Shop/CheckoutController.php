<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function show()
    {
        $items = $this->cart->hydrated();

        if (empty($items)) {
            return redirect()->route('shop.cart')->with('error', 'Votre panier est vide.');
        }

        $total = collect($items)->sum('subtotal');
        $categories = Category::where('is_active', true)->orderBy('position')->get();

        return view('shop.checkout', compact('items', 'total', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_city' => ['nullable', 'string', 'max:255'],
            'customer_address' => ['required', 'string'],
            'customer_notes' => ['nullable', 'string'],
        ]);

        $items = $this->cart->hydrated();

        if (empty($items)) {
            return redirect()->route('shop.cart')->with('error', 'Votre panier est vide.');
        }

        // Vérification finale du stock avant validation (le stock a pu changer depuis l'ajout au panier)
        foreach ($items as $item) {
            if ($item['quantity'] > $item['stock']) {
                return redirect()->route('shop.cart')
                    ->with('error', 'Le stock disponible a changé pour "' . $item['product']->name . '". Merci d\'ajuster votre panier.');
            }
        }

        $order = DB::transaction(function () use ($validated, $items) {
            $total = collect($items)->sum('subtotal');

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_city' => $validated['customer_city'] ?? null,
                'customer_address' => $validated['customer_address'],
                'customer_notes' => $validated['customer_notes'] ?? null,
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'product_variant_id' => $item['variant']?->id,
                    'product_name' => $item['product']->name,
                    'variant_label' => $item['label'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Réservation du stock dès la commande (évite la survente en attendant le paiement)
                if ($item['variant']) {
                    $item['variant']->decrement('stock', $item['quantity']);
                } else {
                    $item['product']->decrement('stock', $item['quantity']);
                }
            }

            return $order;
        });

        $this->cart->clear();

        return redirect()->route('shop.order.confirmation', $order->order_number)
            ->with('success', 'Commande enregistrée avec succès.');
    }
}
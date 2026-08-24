<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        $items = $this->cart->hydrated();
        $total = collect($items)->sum('subtotal');
        $categories = Category::where('is_active', true)->orderBy('position')->get();

        return view('shop.cart', compact('items', 'total', 'categories'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'variant_id' => ['nullable', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->has_variants && empty($validated['variant_id'])) {
            return response()->json(['message' => 'Veuillez sélectionner une variante.'], 422);
        }

        $this->cart->add($validated['product_id'], $validated['variant_id'] ?? null, $validated['quantity']);

        return response()->json([
            'message' => 'Produit ajouté au panier.',
            'cart_count' => $this->cart->count(),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'key' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $this->cart->updateQuantity($validated['key'], $validated['quantity']);

        return redirect()->route('shop.cart')->with('success', 'Panier mis à jour.');
    }

    public function remove(Request $request)
    {
        $validated = $request->validate(['key' => ['required', 'string']]);

        $this->cart->remove($validated['key']);

        return redirect()->route('shop.cart')->with('success', 'Article retiré du panier.');
    }
}
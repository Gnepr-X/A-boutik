<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Session;

class CartService
{
    private const SESSION_KEY = 'cart';

    /**
     * Contenu brut du panier en session : [key => ['product_id', 'variant_id', 'quantity']]
     */
    public function items(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }

    public function add(int $productId, ?int $variantId, int $quantity): void
    {
        $cart = $this->items();
        $key = $this->key($productId, $variantId);

        $cart[$key] = [
            'product_id' => $productId,
            'variant_id' => $variantId,
            'quantity' => ($cart[$key]['quantity'] ?? 0) + $quantity,
        ];

        Session::put(self::SESSION_KEY, $cart);
    }

    public function updateQuantity(string $key, int $quantity): void
    {
        $cart = $this->items();

        if (! isset($cart[$key])) {
            return;
        }

        if ($quantity <= 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['quantity'] = $quantity;
        }

        Session::put(self::SESSION_KEY, $cart);
    }

    public function remove(string $key): void
    {
        $cart = $this->items();
        unset($cart[$key]);
        Session::put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return array_sum(array_column($this->items(), 'quantity'));
    }

    public function key(int $productId, ?int $variantId): string
    {
        return $productId . '_' . ($variantId ?? 0);
    }

    /**
     * Reconstruit le panier avec les données à jour (prix, stock, image)
     * directement depuis la base — jamais depuis la session (évite les prix figés/périmés).
     */
    public function hydrated(): array
    {
        $items = [];

        foreach ($this->items() as $key => $entry) {
            $product = Product::with(['images', 'category'])->find($entry['product_id']);

            if (! $product || ! $product->is_active) {
                continue;
            }

            $variant = $entry['variant_id'] ? ProductVariant::find($entry['variant_id']) : null;

            $price = $variant ? $variant->price : $product->base_price;
            $stock = $variant ? $variant->stock : $product->stock;
            $label = $variant?->label;

            $items[] = [
                'key' => $key,
                'product' => $product,
                'variant' => $variant,
                'label' => $label,
                'price' => $price,
                'stock' => $stock,
                'quantity' => $entry['quantity'],
                'subtotal' => $price * $entry['quantity'],
                'image' => optional($product->images->firstWhere('is_primary', true) ?? $product->images->first())->image_path,
            ];
        }

        return $items;
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->withCount('variants');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->orderByDesc('id')->paginate(20)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        DB::transaction(function () use ($request, $validated) {
            $validated['slug'] = $this->uniqueSlug($validated['name']);
            $validated['has_variants'] = $request->boolean('has_variants');
            $validated['is_active'] = $request->boolean('is_active');
            $validated['is_featured'] = $request->boolean('is_featured');
            $validated['stock'] = $validated['has_variants'] ? 0 : ($validated['stock'] ?? 0);

            $product = Product::create($validated);

            $this->syncImages($request, $product);

            if ($validated['has_variants']) {
                $this->syncVariants($request, $product);
            }
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit créé avec succès.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $product->load('images', 'variants');

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request);

        DB::transaction(function () use ($request, $validated, $product) {
            if ($validated['name'] !== $product->name) {
                $validated['slug'] = $this->uniqueSlug($validated['name'], $product->id);
            }

            $validated['has_variants'] = $request->boolean('has_variants');
            $validated['is_active'] = $request->boolean('is_active');
            $validated['is_featured'] = $request->boolean('is_featured');
            $validated['stock'] = $validated['has_variants'] ? 0 : ($validated['stock'] ?? 0);

            $product->update($validated);

            $this->syncImages($request, $product);

            if ($validated['has_variants']) {
                $this->syncVariants($request, $product);
            } else {
                // Le produit n'a plus de variantes : on supprime celles existantes
                $product->variants()->delete();
            }
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            $this->deleteImageFile($image->image_path);
        }

        $product->delete(); // cascade supprime variantes et images en base

        return back()->with('success', 'Produit supprimé.');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'has_variants' => ['nullable', 'boolean'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
           // 'new_images.*' => ['nullable', 'image', 'max:2048'],
           'new_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'primary_image' => ['nullable', 'string'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer', 'exists:product_images,id'],
            'variants' => ['nullable', 'array'],
            'variants.*.id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'variants.*.size' => ['nullable', 'string', 'max:100'],
            'variants.*.color' => ['nullable', 'string', 'max:100'],
            'variants.*.price_override' => ['nullable', 'numeric', 'min:0'],
            'variants.*.stock' => ['required_with:variants', 'integer', 'min:0'],
            'variants.*.is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function syncImages(Request $request, Product $product): void
    {
        // Suppression des images cochées (édition uniquement)
        if ($request->filled('delete_images')) {
            $images = ProductImage::where('product_id', $product->id)
                ->whereIn('id', $request->delete_images)
                ->get();

            foreach ($images as $image) {
                $this->deleteImageFile($image->image_path);
                $image->delete();
            }
        }

        // Ajout des nouvelles images
        if ($request->hasFile('new_images')) {
            $maxPosition = $product->images()->max('position') ?? 0;

            foreach ($request->file('new_images') as $index => $file) {
                $filename = uniqid('prod_') . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/products'), $filename);

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'uploads/products/' . $filename,
                    'position' => $maxPosition + $index + 1,
                    'is_primary' => false,
                ]);
            }
        }

        // Définition de l'image principale
        if ($request->filled('primary_image')) {
            $product->images()->update(['is_primary' => false]);
            $product->images()->where('id', $request->primary_image)->update(['is_primary' => true]);
        }

        // Si aucune image principale définie, la première devient principale par défaut
        if (! $product->images()->where('is_primary', true)->exists()) {
            $first = $product->images()->orderBy('position')->first();
            $first?->update(['is_primary' => true]);
        }
    }

    private function syncVariants(Request $request, Product $product): void
    {
        $submittedIds = [];

        foreach ($request->input('variants', []) as $variantData) {
            $payload = [
                'size' => $variantData['size'] ?? null,
                'color' => $variantData['color'] ?? null,
                'price_override' => $variantData['price_override'] ?? null,
                'stock' => $variantData['stock'],
                'is_active' => ! empty($variantData['is_active']),
            ];

            if (! empty($variantData['id'])) {
                $variant = ProductVariant::where('product_id', $product->id)->find($variantData['id']);
                if ($variant) {
                    $variant->update($payload);
                    $submittedIds[] = $variant->id;
                }
            } else {
                $payload['product_id'] = $product->id;
                $payload['sku'] = $this->generateSku($product);
                $variant = ProductVariant::create($payload);
                $submittedIds[] = $variant->id;
            }
        }

        // Supprime les variantes existantes qui n'ont pas été soumises (retirées côté formulaire)
        $product->variants()->whereNotIn('id', $submittedIds)->delete();
    }

    private function generateSku(Product $product): string
    {
        do {
            $sku = 'ABK-' . $product->id . '-' . strtoupper(Str::random(5));
        } while (ProductVariant::where('sku', $sku)->exists());

        return $sku;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $i = 1;

        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $original . '-' . $i++;
        }

        return $slug;
    }

    private function deleteImageFile(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }
}
@php $product = $product ?? null; @endphp

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
        <select name="category_id" required class="w-full border-gray-300 rounded-md">
            <option value="">-- Choisir --</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Prix de base (FCFA)</label>
        <input type="number" step="1" min="0" name="base_price" value="{{ old('base_price', $product->base_price ?? '') }}" required
               class="w-full border-gray-300 rounded-md">
        @error('base_price') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Nom du produit</label>
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
           class="w-full border-gray-300 rounded-md">
    @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
    <textarea name="description" rows="4" class="w-full border-gray-300 rounded-md">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="flex gap-6">
    <div class="flex items-center">
        <input type="checkbox" name="is_active" id="is_active" value="1"
               {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }} class="rounded">
        <label for="is_active" class="ml-2 text-sm text-gray-700">Actif</label>
    </div>
    <div class="flex items-center">
        <input type="checkbox" name="is_featured" id="is_featured" value="1"
               {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }} class="rounded">
        <label for="is_featured" class="ml-2 text-sm text-gray-700">Mettre en avant</label>
    </div>
</div>

<hr>

{{-- ===== IMAGES ===== --}}
<div>
    <h3 class="font-semibold mb-2">Images du produit</h3>

    @if ($product && $product->images->isNotEmpty())
        <div class="grid grid-cols-4 gap-3 mb-4">
            @foreach ($product->images as $image)
                <div class="border rounded-md p-2 text-center">
                    <img src="{{ asset($image->image_path) }}" class="w-full h-24 object-cover rounded mb-2">
                    <label class="text-xs flex items-center justify-center gap-1">
                        <input type="radio" name="primary_image" value="{{ $image->id }}" {{ $image->is_primary ? 'checked' : '' }}>
                        Principale
                    </label>
                    <label class="text-xs text-red-600 flex items-center justify-center gap-1 mt-1">
                        <input type="checkbox" name="delete_images[]" value="{{ $image->id }}">
                        Supprimer
                    </label>
                </div>
            @endforeach
        </div>
    @endif

    <label class="block text-sm font-medium text-gray-700 mb-1">Ajouter des images</label>
    <input type="file" name="new_images[]" accept="image/*" multiple class="w-full">
    <p class="text-xs text-gray-500 mt-1">La première image ajoutée devient principale si aucune n'est déjà définie.</p>
</div>

<hr>

{{-- ===== VARIANTES ===== --}}
<div>
    <div class="flex items-center mb-3">
        <input type="checkbox" name="has_variants" id="has_variants" value="1"
               {{ old('has_variants', $product->has_variants ?? false) ? 'checked' : '' }}
               onchange="toggleVariants(this.checked)" class="rounded">
        <label for="has_variants" class="ml-2 font-semibold">Ce produit a des variantes (taille / couleur)</label>
    </div>

    {{-- Stock simple (affiché seulement si pas de variantes) --}}
    <div id="simple-stock-block" class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Stock disponible</label>
        <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}"
               class="w-full border-gray-300 rounded-md md:w-1/3">
    </div>

    {{-- Bloc variantes --}}
    <div id="variants-block" class="hidden">
        <table class="w-full text-sm border" id="variants-table">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-2 text-left">Taille</th>
                    <th class="p-2 text-left">Couleur</th>
                    <th class="p-2 text-left">Prix spécifique (optionnel)</th>
                    <th class="p-2 text-left">Stock</th>
                    <th class="p-2 text-left">Active</th>
                    <th class="p-2"></th>
                </tr>
            </thead>
            <tbody id="variants-tbody">
                @if ($product && $product->has_variants)
                    @foreach ($product->variants as $i => $variant)
                        <tr class="variant-row border-t">
                            <td class="p-2">
                                <input type="hidden" name="variants[{{ $i }}][id]" value="{{ $variant->id }}">
                                <input type="text" name="variants[{{ $i }}][size]" value="{{ $variant->size }}" class="w-full border-gray-300 rounded-md text-sm">
                            </td>
                            <td class="p-2">
                                <input type="text" name="variants[{{ $i }}][color]" value="{{ $variant->color }}" class="w-full border-gray-300 rounded-md text-sm">
                            </td>
                            <td class="p-2">
                                <input type="number" name="variants[{{ $i }}][price_override]" value="{{ $variant->price_override }}" min="0" class="w-full border-gray-300 rounded-md text-sm">
                            </td>
                            <td class="p-2">
                                <input type="number" name="variants[{{ $i }}][stock]" value="{{ $variant->stock }}" min="0" required class="w-full border-gray-300 rounded-md text-sm">
                            </td>
                            <td class="p-2 text-center">
                                <input type="checkbox" name="variants[{{ $i }}][is_active]" value="1" {{ $variant->is_active ? 'checked' : '' }}>
                            </td>
                            <td class="p-2 text-center">
                                <button type="button" onclick="this.closest('tr').remove()" class="text-red-600 text-xs">Retirer</button>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>

        <button type="button" onclick="addVariantRow()" class="mt-3 text-sm text-blue-600">+ Ajouter une variante</button>
    </div>
</div>
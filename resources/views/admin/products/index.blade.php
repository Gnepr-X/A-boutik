@extends('admin.layouts.app')

@section('title', 'Produits')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Produits</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-gray-900 text-white px-4 py-2 rounded-md text-sm">
            + Nouveau produit
        </a>
    </div>

    <form method="GET" class="flex gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un produit..."
               class="border-gray-300 rounded-md text-sm flex-1">
        <select name="category" class="border-gray-300 rounded-md text-sm">
            <option value="">Toutes catégories</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-gray-200 px-4 py-2 rounded-md text-sm">Filtrer</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="p-3">Produit</th>
                    <th class="p-3">Catégorie</th>
                    <th class="p-3">Prix de base</th>
                    <th class="p-3">Stock</th>
                    <th class="p-3">Statut</th>
                    <th class="p-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($products as $product)
                    <tr>
                        <td class="p-3 font-medium">
                            {{ $product->name }}
                            @if ($product->has_variants)
                                <span class="text-xs text-gray-500">({{ $product->variants_count }} variante(s))</span>
                            @endif
                        </td>
                        <td class="p-3">{{ $product->category->name }}</td>
                        <td class="p-3">{{ number_format($product->base_price, 0, ',', ' ') }} FCFA</td>
                        <td class="p-3">{{ $product->has_variants ? '—' : $product->stock }}</td>
                        <td class="p-3">
                            @if ($product->is_active)
                                <span class="text-green-700 bg-green-100 px-2 py-0.5 rounded text-xs">Actif</span>
                            @else
                                <span class="text-gray-600 bg-gray-100 px-2 py-0.5 rounded text-xs">Inactif</span>
                            @endif
                        </td>
                        <td class="p-3 text-right space-x-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Supprimer ce produit ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-gray-500">Aucun produit.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
@endsection
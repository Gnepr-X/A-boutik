@extends('shop.layouts.app')

@section('title', $category->name . ' — A-Boutik')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold">{{ $category->name }}</h1>
                @if ($category->description)
                    <p class="text-gray-600 text-sm mt-1">{{ $category->description }}</p>
                @endif
            </div>

            <form method="GET" class="text-sm">
                <select name="sort" onchange="this.form.submit()" class="border-gray-300 rounded-md">
                    <option value="">Trier par</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
                </select>
            </form>
        </div>

        @if ($products->isEmpty())
            <p class="text-gray-500">Aucun produit disponible dans cette catégorie pour le moment.</p>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($products as $product)
                    @include('shop.partials.product-card', ['product' => $product])
                @endforeach
            </div>

            <div class="mt-6">{{ $products->links() }}</div>
        @endif

    </div>
@endsection
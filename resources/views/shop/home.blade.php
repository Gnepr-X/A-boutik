@extends('shop.layouts.app')

@section('title', 'A-Boutik — Boutique en ligne')

@section('content')

    {{-- Bannière --}}
    <section class="bg-gradient-to-br from-gray-900 via-indigo-950 to-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 py-20 text-center">
            <span class="inline-block bg-white/10 text-indigo-200 text-xs font-medium px-3 py-1 rounded-full mb-4">
                Paiement sécurisé via Wave
            </span>
            <h1 class="text-3xl md:text-5xl font-extrabold mb-4 leading-tight">
                Tout ce qu'il vous faut,<br class="hidden md:block"> en un clic
            </h1>
            <p class="text-gray-300 text-lg max-w-xl mx-auto">
                Découvrez notre sélection de produits, toutes catégories confondues, livrés chez vous.
            </p>
            <a href="#categories" class="inline-block mt-8 bg-white text-gray-900 px-6 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
                Explorer la boutique
            </a>
        </div>
    </section>

    {{-- Catégories --}}
    <section id="categories" class="max-w-7xl mx-auto px-4 py-14">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold">Nos catégories</h2>
        </div>

        @if ($categories->isEmpty())
            <div class="bg-white border border-dashed rounded-xl p-10 text-center text-gray-500">
                Aucune catégorie disponible pour le moment. Revenez bientôt !
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                @foreach ($categories as $category)
                    <a href="{{ route('shop.category', $category) }}"
                       class="group bg-white rounded-xl shadow-sm border overflow-hidden hover:shadow-lg hover:-translate-y-1 transition duration-200">
                        <div class="h-32 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center overflow-hidden">
                            @if ($category->image)
                                <img src="{{ asset($category->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <span class="text-3xl">🛍️</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <p class="font-semibold">{{ $category->name }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ $category->active_products_count }} produit(s)</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Produits en avant --}}
    @if ($featuredProducts->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 py-14">
            <h2 class="text-2xl font-bold mb-6">✨ Sélection du moment</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                @foreach ($featuredProducts as $product)
                    @include('shop.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif

    {{-- Derniers produits --}}
    <section class="max-w-7xl mx-auto px-4 py-14">
        <h2 class="text-2xl font-bold mb-6">Nouveautés</h2>

        @if ($latestProducts->isEmpty())
            <div class="bg-white border border-dashed rounded-xl p-10 text-center text-gray-500">
                Aucun produit en ligne pour le moment. Ajoutez-en depuis l'espace admin.
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                @foreach ($latestProducts as $product)
                    @include('shop.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </section>

@endsection
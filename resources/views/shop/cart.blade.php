@extends('shop.layouts.app')

@section('title', 'Mon panier — A-Boutik')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold mb-6">Mon panier</h1>

    @if (session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-sm">{{ session('error') }}</div>
    @endif
    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm">{{ session('success') }}</div>
    @endif

    @if (empty($items))
        <div class="bg-white border border-dashed rounded-xl p-10 text-center text-gray-500">
            Votre panier est vide.
            <div class="mt-4">
                <a href="{{ route('shop.home') }}" class="text-indigo-600 font-medium hover:underline">Continuer mes achats</a>
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border divide-y">
            @foreach ($items as $item)
                <div class="flex flex-wrap items-center gap-4 p-4">
                    <div class="w-16 h-16 bg-gray-100 rounded-md overflow-hidden flex-shrink-0">
                        @if ($item['image'])
                            <img src="{{ asset($item['image']) }}" class="w-full h-full object-cover">
                        @endif
                    </div>

                    <div class="flex-1 min-w-[150px]">
                        <p class="font-medium">{{ $item['product']->name }}</p>
                        @if ($item['label'])
                            <p class="text-xs text-gray-500">{{ $item['label'] }}</p>
                        @endif
                        <p class="text-sm text-gray-600 mt-1">{{ number_format($item['price'], 0, ',', ' ') }} FCFA</p>
                        @if ($item['stock'] <= 0)
                            <p class="text-xs text-red-600 mt-1">Rupture de stock</p>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('shop.cart.update') }}" class="flex items-center gap-2">
                        @csrf
                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ max($item['stock'], 1) }}"
                               class="w-16 border-gray-300 rounded-md text-sm">
                        <button type="submit" class="text-xs text-indigo-600 hover:underline">Mettre à jour</button>
                    </form>

                    <p class="font-semibold w-28 text-right">{{ number_format($item['subtotal'], 0, ',', ' ') }} FCFA</p>

                    <form method="POST" action="{{ route('shop.cart.remove') }}">
                        @csrf
                        <input type="hidden" name="key" value="{{ $item['key'] }}">
                        <button type="submit" class="text-red-600 text-sm hover:underline">Retirer</button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="mt-6 flex justify-end items-center gap-6">
            <p class="text-lg">Total : <span class="font-bold">{{ number_format($total, 0, ',', ' ') }} FCFA</span></p>
            <a href="{{ route('shop.checkout') }}" class="bg-gray-900 text-white px-6 py-3 rounded-full font-medium hover:bg-gray-800 transition">
                Passer la commande
            </a>
        </div>
    @endif
</div>
@endsection
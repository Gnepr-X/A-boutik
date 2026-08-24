@extends('admin.layouts.app')

@section('title', 'Tableau de bord')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Tableau de bord</h1>

    {{-- Cartes statistiques --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-5">
            <p class="text-sm text-gray-500">Commandes totales</p>
            <p class="text-3xl font-bold mt-1">{{ $stats['total_orders'] }}</p>
        </div>
        <div class="bg-yellow-50 rounded-lg shadow p-5 border border-yellow-200">
            <p class="text-sm text-yellow-700">À valider</p>
            <p class="text-3xl font-bold mt-1 text-yellow-800">{{ $stats['pending_validation'] }}</p>
            @if ($stats['pending_validation'] > 0)
                <a href="{{ route('admin.orders.index', ['status' => 'awaiting_validation']) }}" class="text-xs text-yellow-700 hover:underline">Voir →</a>
            @endif
        </div>
        <div class="bg-green-50 rounded-lg shadow p-5 border border-green-200">
            <p class="text-sm text-green-700">Commandes confirmées</p>
            <p class="text-3xl font-bold mt-1 text-green-800">{{ $stats['confirmed_orders'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-5">
            <p class="text-sm text-gray-500">Chiffre d'affaires confirmé</p>
            <p class="text-2xl font-bold mt-1">{{ number_format($stats['revenue_confirmed'], 0, ',', ' ') }} FCFA</p>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6">

        {{-- Dernières commandes --}}
        <div class="md:col-span-2 bg-white rounded-lg shadow p-6">
            <h2 class="font-semibold mb-4">Dernières commandes</h2>
            <table class="w-full text-sm">
                <thead class="text-left text-gray-500 border-b">
                    <tr>
                        <th class="pb-2">N°</th>
                        <th class="pb-2">Client</th>
                        <th class="pb-2">Total</th>
                        <th class="pb-2">Statut</th>
                        <th class="pb-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td class="py-2 font-mono text-xs">{{ $order->order_number }}</td>
                            <td class="py-2">{{ $order->customer_name }}</td>
                            <td class="py-2">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</td>
                            <td class="py-2">
                                <span class="bg-gray-100 px-2 py-0.5 rounded text-xs">{{ $order->statusLabel() }}</span>
                            </td>
                            <td class="py-2 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline text-xs">Voir</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-gray-500">Aucune commande.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Stock faible --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="font-semibold mb-4">Stock faible (≤ 5)</h2>
            @if ($lowStockProducts->isEmpty())
                <p class="text-sm text-gray-500">Aucun produit en stock faible.</p>
            @else
                <ul class="space-y-2 text-sm">
                    @foreach ($lowStockProducts as $product)
                        <li class="flex justify-between">
                            <a href="{{ route('admin.products.edit', $product) }}" class="hover:underline">{{ $product->name }}</a>
                            <span class="text-red-600 font-medium">{{ $product->stock }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
@extends('admin.layouts.app')

@section('title', 'Commandes')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Commandes</h1>

    <div class="flex gap-2 mb-4 text-sm flex-wrap">
        <a href="{{ route('admin.orders.index') }}"
           class="px-3 py-1.5 rounded-full border {{ ! request('status') ? 'bg-gray-900 text-white' : 'bg-white' }}">
            Toutes
        </a>
        @foreach (['pending' => 'En attente paiement', 'awaiting_validation' => 'À valider', 'confirmed' => 'Confirmées', 'rejected' => 'Rejetées', 'shipped' => 'Expédiées', 'delivered' => 'Livrées', 'cancelled' => 'Annulées'] as $key => $label)
            <a href="{{ route('admin.orders.index', ['status' => $key]) }}"
               class="px-3 py-1.5 rounded-full border {{ request('status') === $key ? 'bg-gray-900 text-white' : 'bg-white' }}">
                {{ $label }} ({{ $statusCounts[$key] ?? 0 }})
            </a>
        @endforeach
    </div>

    <form method="GET" class="mb-4">
        @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <input type="text" name="search" value="{{ request('search') }}" placeholder="N° commande, nom, téléphone..."
               class="border-gray-300 rounded-md text-sm w-80">
        <button type="submit" class="bg-gray-200 px-4 py-2 rounded-md text-sm">Rechercher</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="p-3">N° commande</th>
                    <th class="p-3">Client</th>
                    <th class="p-3">Téléphone</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Statut</th>
                    <th class="p-3">Date</th>
                    <th class="p-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($orders as $order)
                    <tr class="{{ $order->status === 'awaiting_validation' ? 'bg-yellow-50' : '' }}">
                        <td class="p-3 font-mono">{{ $order->order_number }}</td>
                        <td class="p-3">{{ $order->customer_name }}</td>
                        <td class="p-3">{{ $order->customer_phone }}</td>
                        <td class="p-3">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</td>
                        <td class="p-3">
                            @php
                                $colors = [
                                    'pending' => 'bg-gray-100 text-gray-700',
                                    'awaiting_validation' => 'bg-yellow-100 text-yellow-800',
                                    'confirmed' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                    'shipped' => 'bg-blue-100 text-blue-800',
                                    'delivered' => 'bg-indigo-100 text-indigo-800',
                                    'cancelled' => 'bg-gray-200 text-gray-600',
                                ];
                            @endphp
                            <span class="{{ $colors[$order->status] }} px-2 py-0.5 rounded text-xs">{{ $order->statusLabel() }}</span>
                        </td>
                        <td class="p-3 text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="p-3 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline">Voir</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-4 text-center text-gray-500">Aucune commande.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $orders->links() }}</div>
@endsection
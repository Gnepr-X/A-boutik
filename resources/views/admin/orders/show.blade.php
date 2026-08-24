@extends('admin.layouts.app')

@section('title', 'Commande ' . $order->order_number)

@section('content')
    <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="text-2xl font-bold">Commande {{ $order->order_number }}</h1>
            <p class="text-gray-500 text-sm">{{ $order->created_at->format('d/m/Y à H:i') }}</p>
        </div>
        <span class="bg-gray-100 px-3 py-1 rounded text-sm font-medium">{{ $order->statusLabel() }}</span>
    </div>

    <div class="grid md:grid-cols-3 gap-6">

        {{-- Colonne principale --}}
        <div class="md:col-span-2 space-y-6">

            {{-- Articles --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="font-semibold mb-4">Articles commandés</h2>
                <table class="w-full text-sm">
                    <thead class="text-left text-gray-500 border-b">
                        <tr>
                            <th class="pb-2">Produit</th>
                            <th class="pb-2">Qté</th>
                            <th class="pb-2">Prix unit.</th>
                            <th class="pb-2 text-right">Sous-total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="py-2">
                                    {{ $item->product_name }}
                                    @if ($item->variant_label)
                                        <span class="text-gray-500 text-xs">({{ $item->variant_label }})</span>
                                    @endif
                                </td>
                                <td class="py-2">{{ $item->quantity }}</td>
                                <td class="py-2">{{ number_format($item->unit_price, 0, ',', ' ') }} FCFA</td>
                                <td class="py-2 text-right">{{ number_format($item->subtotal, 0, ',', ' ') }} FCFA</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="flex justify-end mt-4 font-bold">
                    Total : {{ number_format($order->total_amount, 0, ',', ' ') }} FCFA
                </div>
            </div>

            {{-- Preuve de paiement --}}
            @if ($order->payment)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="font-semibold mb-4">Preuve de paiement</h2>

                    <img src="{{ asset($order->payment->proof_image) }}"
                         class="max-w-sm rounded-lg border cursor-pointer"
                         onclick="window.open(this.src, '_blank')">

                    @if ($order->payment->wave_reference)
                        <p class="text-sm text-gray-600 mt-3">Référence Wave communiquée : <span class="font-mono">{{ $order->payment->wave_reference }}</span></p>
                    @endif

                    @if ($order->payment->status === 'validated')
                        <p class="text-sm text-green-700 mt-3">
                            ✓ Validé par {{ $order->payment->validator?->name }} le {{ $order->payment->validated_at->format('d/m/Y H:i') }}
                        </p>
                    @elseif ($order->payment->status === 'rejected')
                        <p class="text-sm text-red-700 mt-3">
                            ✗ Rejeté — motif : {{ $order->payment->rejection_reason }}
                        </p>
                    @endif

                    @if ($order->status === 'awaiting_validation')
                        <div class="flex gap-3 mt-5">
                            <form method="POST" action="{{ route('admin.orders.validate', $order) }}"
                                  onsubmit="return confirm('Confirmer la validation de ce paiement ?');">
                                @csrf
                                <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded-md text-sm hover:bg-green-700">
                                    ✓ Valider le paiement
                                </button>
                            </form>

                            <button type="button" onclick="document.getElementById('reject-modal').classList.remove('hidden')"
                                    class="bg-red-600 text-white px-5 py-2 rounded-md text-sm hover:bg-red-700">
                                ✗ Rejeter le paiement
                            </button>
                        </div>

                        {{-- Modal de rejet --}}
                        <div id="reject-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                            <div class="bg-white rounded-lg p-6 w-full max-w-md">
                                <h3 class="font-semibold mb-3">Motif du rejet</h3>
                                <form method="POST" action="{{ route('admin.orders.reject', $order) }}">
                                    @csrf
                                    <textarea name="rejection_reason" rows="3" required
                                              class="w-full border-gray-300 rounded-md text-sm mb-4"
                                              placeholder="ex: Le montant envoyé ne correspond pas au total de la commande"></textarea>
                                    <div class="flex justify-end gap-3">
                                        <button type="button" onclick="document.getElementById('reject-modal').classList.add('hidden')"
                                                class="px-4 py-2 text-sm text-gray-600">Annuler</button>
                                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md text-sm hover:bg-red-700">
                                            Confirmer le rejet
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-6 text-gray-500 text-sm">
                    Aucune preuve de paiement envoyée pour l'instant.
                </div>
            @endif

            {{-- Suivi logistique --}}
            @if ($order->status === 'confirmed')
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="font-semibold mb-4">Suivi logistique</h2>
                    <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="flex gap-3">
                        @csrf
                        <button type="submit" name="status" value="shipped"
                                class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">
                            Marquer comme expédiée
                        </button>
                    </form>
                </div>
            @elseif ($order->status === 'shipped')
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="font-semibold mb-4">Suivi logistique</h2>
                    <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="flex gap-3">
                        @csrf
                        <input type="hidden" name="status" value="delivered">
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">
                            Marquer comme livrée
                        </button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Colonne infos client --}}
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="font-semibold mb-4">Client</h2>
                <div class="space-y-2 text-sm">
                    <p><span class="text-gray-500">Nom :</span> {{ $order->customer_name }}</p>
                    <p><span class="text-gray-500">Téléphone :</span> {{ $order->customer_phone }}</p>
                    @if ($order->customer_city)
                        <p><span class="text-gray-500">Ville :</span> {{ $order->customer_city }}</p>
                    @endif
                    <p><span class="text-gray-500">Adresse :</span><br>{{ $order->customer_address }}</p>
                    @if ($order->customer_notes)
                        <p><span class="text-gray-500">Notes :</span><br>{{ $order->customer_notes }}</p>
                    @endif
                </div>
            </div>

            @if (! in_array($order->status, ['delivered', 'cancelled']))
                <div class="bg-white rounded-lg shadow p-6">
                    <form method="POST" action="{{ route('admin.orders.cancel', $order) }}"
                          onsubmit="return confirm('Annuler cette commande ? Le stock réservé sera restauré.');">
                        @csrf
                        <button type="submit" class="w-full text-red-600 text-sm hover:underline">
                            Annuler cette commande
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
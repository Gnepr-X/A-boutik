@extends('shop.layouts.app')

@section('title', 'Commande ' . $order->order_number . ' — A-Boutik')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-14 text-center">
    <div class="text-5xl mb-4">✅</div>
    <h1 class="text-2xl font-bold mb-2">Commande enregistrée !</h1>
    <p class="text-gray-600 mb-6">Numéro de commande : <span class="font-mono font-semibold">{{ $order->order_number }}</span></p>

    <div class="bg-white border rounded-xl p-6 text-left space-y-3">
        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Client</span>
            <span>{{ $order->customer_name }}</span>
        </div>
        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Téléphone</span>
            <span>{{ $order->customer_phone }}</span>
        </div>
        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Total</span>
            <span class="font-bold">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</span>
        </div>
        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Statut</span>
            <span class="bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded text-xs">{{ $order->statusLabel() }}</span>
        </div>
    </div>

    <div class="mt-8 p-4 bg-indigo-50 rounded-xl text-sm text-indigo-900">
        @if (in_array($order->status, ['pending', 'rejected']))
            <div class="mt-8 p-6 bg-indigo-50 rounded-xl text-left">
                <p class="font-semibold text-indigo-900 mb-2">Prochaine étape : effectuer le paiement</p>
                <p class="text-sm text-indigo-800 mb-4">
                    Réglez le montant de {{ number_format($order->total_amount, 0, ',', ' ') }} FCFA via Wave, puis envoyez votre preuve de paiement.
                </p>
                <a href="{{ route('shop.payment', $order) }}"
                class="inline-block bg-gray-900 text-white px-6 py-2.5 rounded-full text-sm font-medium hover:bg-gray-800 transition">
                    Payer avec Wave →
                </a>
            </div>
        @elseif ($order->status === 'awaiting_validation')
            <div class="mt-8 p-4 bg-yellow-50 rounded-xl text-sm text-yellow-900">
                Votre preuve de paiement a été envoyée et est en attente de validation par notre équipe.
            </div>
        @elseif ($order->status === 'confirmed')
            <div class="mt-8 p-4 bg-green-50 rounded-xl text-sm text-green-900">
                Paiement confirmé ✓ Votre commande est en cours de préparation.
            </div>
        @endif    
    </div>

    <a href="{{ route('shop.home') }}" class="inline-block mt-8 text-indigo-600 font-medium hover:underline">
        ← Retour à la boutique
    </a>
</div>
@endsection
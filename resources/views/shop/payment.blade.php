@extends('shop.layouts.app')

@section('title', 'Paiement — Commande ' . $order->order_number)

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold mb-2">Paiement de votre commande</h1>
    <p class="text-gray-500 text-sm mb-8">Commande n° {{ $order->order_number }}</p>

    @if ($order->status === 'rejected' && $order->payment && $order->payment->rejection_reason)
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-800">
            <p class="font-semibold mb-1">Votre précédente preuve de paiement a été rejetée</p>
            <p>Motif : {{ $order->payment->rejection_reason }}</p>
            <p class="mt-2">Merci de renvoyer une nouvelle preuve ci-dessous.</p>
        </div>
    @endif

    {{-- Instructions de paiement --}}
    <div class="bg-white border rounded-xl p-6 mb-8">
        <h2 class="font-semibold mb-4">Instructions de paiement Wave</h2>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Montant à payer</span>
                <span class="font-bold text-lg">{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Numéro Wave</span>
                <span class="font-mono font-semibold">{{ config('services.wave.merchant_number') }}</span>            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Nom du bénéficiaire</span>
                <span>{{ config('services.wave.merchant_name') }}</span>
            </div>
        </div>

        <ol class="list-decimal list-inside text-sm text-gray-600 mt-5 space-y-1">
            <li>Ouvrez votre application Wave.</li>
            <li>Envoyez exactement <strong>{{ number_format($order->total_amount, 0, ',', ' ') }} FCFA</strong> au numéro ci-dessus.</li>
            <li>Faites une capture d'écran de la confirmation de paiement.</li>
            <li>Uploadez cette capture ci-dessous.</li>
        </ol>
    </div>

    {{-- Formulaire upload preuve --}}
    <form method="POST" action="{{ route('shop.payment.store', $order) }}" enctype="multipart/form-data"
          class="bg-white border rounded-xl p-6 space-y-4">
        @csrf

        @if ($errors->any())
            <div class="p-3 bg-red-100 text-red-800 rounded text-sm">{{ $errors->first() }}</div>
        @endif

        <div>
            <label class="block text-sm font-medium mb-1">Capture d'écran de paiement</label>
            <input type="file" name="proof_image" accept="image/*" required class="w-full">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Référence de transaction Wave (optionnel)</label>
            <input type="text" name="wave_reference" value="{{ old('wave_reference') }}"
                   class="w-full border-gray-300 rounded-md" placeholder="Visible sur votre reçu Wave">
        </div>

        <button type="submit" class="w-full bg-gray-900 text-white py-3 rounded-md font-medium hover:bg-gray-800 transition">
            Envoyer ma preuve de paiement
        </button>
    </form>
</div>
@endsection
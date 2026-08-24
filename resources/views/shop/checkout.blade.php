@extends('shop.layouts.app')

@section('title', 'Finaliser la commande — A-Boutik')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold mb-6">Finaliser ma commande</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid md:grid-cols-3 gap-8">
        <form method="POST" action="{{ route('shop.checkout.store') }}" class="md:col-span-2 bg-white p-6 rounded-xl shadow-sm border space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">Nom complet</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                       class="w-full border-gray-300 rounded-md">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Téléphone (WhatsApp de préférence)</label>
                <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required placeholder="ex: 07 00 00 00 00"
                       class="w-full border-gray-300 rounded-md">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Ville</label>
                <input type="text" name="customer_city" value="{{ old('customer_city') }}"
                       class="w-full border-gray-300 rounded-md">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Adresse de livraison</label>
                <textarea name="customer_address" rows="3" required
                          class="w-full border-gray-300 rounded-md">{{ old('customer_address') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Notes (optionnel)</label>
                <textarea name="customer_notes" rows="2"
                          class="w-full border-gray-300 rounded-md">{{ old('customer_notes') }}</textarea>
            </div>

            <button type="submit" class="w-full bg-gray-900 text-white py-3 rounded-md font-medium hover:bg-gray-800 transition">
                Confirmer la commande
            </button>

            <p class="text-xs text-gray-500">
                Après confirmation, vous recevrez les instructions pour effectuer le paiement via Wave.
            </p>
        </form>

        <div class="bg-white p-6 rounded-xl shadow-sm border h-fit">
            <h2 class="font-semibold mb-4">Récapitulatif</h2>
            <div class="space-y-3 text-sm">
                @foreach ($items as $item)
                    <div class="flex justify-between">
                        <span>
                            {{ $item['product']->name }}
                            @if ($item['label'])<span class="text-gray-500">({{ $item['label'] }})</span>@endif
                            × {{ $item['quantity'] }}
                        </span>
                        <span>{{ number_format($item['subtotal'], 0, ',', ' ') }} FCFA</span>
                    </div>
                @endforeach
            </div>
            <hr class="my-4">
            <div class="flex justify-between font-bold">
                <span>Total</span>
                <span>{{ number_format($total, 0, ',', ' ') }} FCFA</span>
            </div>
        </div>
    </div>
</div>
@endsection
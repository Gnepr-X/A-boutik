<a href="{{ route('shop.product', $product) }}"
   class="group bg-white rounded-xl shadow-sm border overflow-hidden hover:shadow-lg hover:-translate-y-1 transition duration-200 block">
    <div class="h-44 bg-gray-100 flex items-center justify-center overflow-hidden relative">
        @php $primary = $product->images->firstWhere('is_primary', true) ?? $product->images->first(); @endphp
        @if ($primary)
            <img src="{{ asset($primary->image_path) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        @else
            <span class="text-3xl">📦</span>
        @endif

        @if (! $product->is_in_stock)
            <span class="absolute top-2 left-2 bg-red-600 text-white text-xs font-medium px-2 py-1 rounded">
                Rupture
            </span>
        @endif
    </div>
    <div class="p-4">
        <p class="text-xs text-gray-500">{{ $product->category->name }}</p>
        <p class="font-medium text-sm truncate mt-0.5">{{ $product->name }}</p>
        <p class="font-bold mt-2 text-gray-900">{{ number_format($product->base_price, 0, ',', ' ') }} FCFA</p>
    </div>
</a>
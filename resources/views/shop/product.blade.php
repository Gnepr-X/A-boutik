@extends('shop.layouts.app')

@section('title', $product->name . ' — A-Boutik')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">

        <nav class="text-sm text-gray-500 mb-6">
            <a href="{{ route('shop.home') }}" class="hover:underline">Accueil</a> /
            <a href="{{ route('shop.category', $product->category) }}" class="hover:underline">{{ $product->category->name }}</a> /
            <span class="text-gray-800">{{ $product->name }}</span>
        </nav>

        <div class="grid md:grid-cols-2 gap-10">

            {{-- Galerie images --}}
            <div>
                @php $mainImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first(); @endphp

                <div class="h-96 bg-gray-100 rounded-lg overflow-hidden mb-3">
                    @if ($mainImage)
                        <img id="main-image" src="{{ asset($mainImage->image_path) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">Pas d'image</div>
                    @endif
                </div>

                @if ($product->images->count() > 1)
                    <div class="flex gap-2">
                        @foreach ($product->images as $image)
                            <img src="{{ asset($image->image_path) }}"
                                 onclick="document.getElementById('main-image').src = this.src"
                                 class="w-16 h-16 object-cover rounded border cursor-pointer hover:opacity-75">
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Détails et sélection --}}
            <div>
                <p class="text-sm text-gray-500">{{ $product->category->name }}</p>
                <h1 class="text-2xl font-bold mt-1">{{ $product->name }}</h1>

                <p id="display-price" class="text-2xl font-bold text-gray-900 mt-3">
                    {{ number_format($product->base_price, 0, ',', ' ') }} FCFA
                </p>

                @if ($product->description)
                    <p class="text-gray-600 mt-4">{{ $product->description }}</p>
                @endif

                <form id="add-to-cart-form" class="mt-6 space-y-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    @if ($product->has_variants)
                        @if ($sizes->isNotEmpty())
                            <div>
                                <label class="block text-sm font-medium mb-2">Taille</label>
                                <div class="flex gap-2 flex-wrap">
                                    @foreach ($sizes as $size)
                                        <button type="button" class="size-option border rounded-md px-4 py-2 text-sm hover:border-gray-900"
                                                data-size="{{ $size }}">{{ $size }}</button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($colors->isNotEmpty())
                            <div>
                                <label class="block text-sm font-medium mb-2">Couleur</label>
                                <div class="flex gap-2 flex-wrap">
                                    @foreach ($colors as $color)
                                        <button type="button" class="color-option border rounded-md px-4 py-2 text-sm hover:border-gray-900"
                                                data-color="{{ $color }}">{{ $color }}</button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <input type="hidden" name="variant_id" id="selected-variant-id">
                        <p id="variant-feedback" class="text-sm text-gray-500"></p>

                        {{-- Données des variantes pour le JS --}}
                        <script id="variants-data" type="application/json">
                            {!! $product->activeVariants->map(fn ($v) => [
                                'id' => $v->id,
                                'size' => $v->size,
                                'color' => $v->color,
                                'price' => (float) $v->price,
                                'stock' => $v->stock,
                            ])->toJson() !!}
                        </script>
                    @else
                        <p class="text-sm {{ $product->is_in_stock ? 'text-green-700' : 'text-red-600' }}">
                            {{ $product->is_in_stock ? $product->stock . ' en stock' : 'Rupture de stock' }}
                        </p>
                    @endif

                    <div class="flex items-center gap-3">
                        <label class="text-sm font-medium">Quantité</label>
                        <input type="number" name="quantity" id="quantity" value="1" min="1"
                               class="w-20 border-gray-300 rounded-md">
                    </div>

                    <button type="submit" id="add-to-cart-btn"
                            class="w-full bg-gray-900 text-white py-3 rounded-md font-medium hover:bg-gray-800 disabled:opacity-50"
                            {{ (! $product->has_variants && ! $product->is_in_stock) ? 'disabled' : '' }}>
                        Ajouter au panier
                    </button>
                </form>
            </div>
        </div>

        {{-- Produits similaires --}}
        @if ($relatedProducts->isNotEmpty())
            <section class="mt-16">
                <h2 class="text-xl font-bold mb-4">Produits similaires</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach ($relatedProducts as $related)
                        @include('shop.partials.product-card', ['product' => $related])
                    @endforeach
                </div>
            </section>
        @endif

    </div>

    @if ($product->has_variants)
        <script>
            const variants = JSON.parse(document.getElementById('variants-data').textContent);
            let selectedSize = null;
            let selectedColor = null;
            const hasSizes = {{ $sizes->isNotEmpty() ? 'true' : 'false' }};
            const hasColors = {{ $colors->isNotEmpty() ? 'true' : 'false' }};

            document.querySelectorAll('.size-option').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.size-option').forEach(b => b.classList.remove('border-gray-900', 'bg-gray-900', 'text-white'));
                    btn.classList.add('border-gray-900', 'bg-gray-900', 'text-white');
                    selectedSize = btn.dataset.size;
                    updateVariant();
                });
            });

            document.querySelectorAll('.color-option').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.color-option').forEach(b => b.classList.remove('border-gray-900', 'bg-gray-900', 'text-white'));
                    btn.classList.add('border-gray-900', 'bg-gray-900', 'text-white');
                    selectedColor = btn.dataset.color;
                    updateVariant();
                });
            });

            function updateVariant() {
                if (hasSizes && !selectedSize) return;
                if (hasColors && !selectedColor) return;

                const match = variants.find(v =>
                    (!hasSizes || v.size === selectedSize) &&
                    (!hasColors || v.color === selectedColor)
                );

                const feedback = document.getElementById('variant-feedback');
                const btn = document.getElementById('add-to-cart-btn');
                const priceDisplay = document.getElementById('display-price');

                if (match) {
                    document.getElementById('selected-variant-id').value = match.id;
                    priceDisplay.textContent = new Intl.NumberFormat('fr-FR').format(match.price) + ' FCFA';

                    if (match.stock > 0) {
                        feedback.textContent = match.stock + ' en stock';
                        feedback.className = 'text-sm text-green-700';
                        btn.disabled = false;
                    } else {
                        feedback.textContent = 'Rupture de stock pour cette combinaison';
                        feedback.className = 'text-sm text-red-600';
                        btn.disabled = true;
                    }
                } else {
                    document.getElementById('selected-variant-id').value = '';
                    feedback.textContent = 'Cette combinaison n\'existe pas';
                    feedback.className = 'text-sm text-red-600';
                    btn.disabled = true;
                }
            }

            // Au chargement, désactive le bouton tant qu'aucune variante n'est sélectionnée
            document.getElementById('add-to-cart-btn').disabled = true;
        </script>
    @endif
    <script>
        document.getElementById('add-to-cart-form').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const btn = document.getElementById('add-to-cart-btn');
            const originalText = btn.textContent;
            btn.disabled = true;
            btn.textContent = 'Ajout en cours...';

            fetch('{{ route('shop.cart.add') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData,
            })
            .then(async (response) => {
                const data = await response.json();
                if (! response.ok) {
                    throw new Error(data.message || 'Une erreur est survenue.');
                }
                return data;
            })
            .then((data) => {
                btn.textContent = 'Ajouté ✓';
                document.querySelectorAll('.cart-count-badge').forEach(el => el.textContent = data.cart_count);
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.disabled = false;
                }, 1200);
            })
            .catch((error) => {
                alert(error.message);
                btn.textContent = originalText;
                btn.disabled = false;
            });
        });
    </script>
@endsection
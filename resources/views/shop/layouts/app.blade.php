<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'A-Boutik')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

    <header class="bg-white/95 backdrop-blur border-b sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('shop.home') }}" class="text-xl font-extrabold tracking-tight">
                A-<span class="text-indigo-600">Boutik</span>
            </a>

            <nav class="hidden md:flex gap-6 text-sm font-medium text-gray-600">
                <a href="{{ route('shop.home') }}" class="hover:text-indigo-600 transition">Accueil</a>
                @isset($categories)
                    @foreach ($categories->take(6) as $cat)
                        <a href="{{ route('shop.category', $cat) }}" class="hover:text-indigo-600 transition">{{ $cat->name }}</a>
                    @endforeach
                @endisset
            </nav>

            @php $cartCount = collect(session('cart', []))->sum('quantity'); @endphp

            <a href="{{ route('shop.cart') }}" class="relative flex items-center gap-2 bg-gray-900 text-white px-4 py-2 rounded-full text-sm font-medium hover:bg-gray-800 transition">
                <span>🛒</span> Panier
                <span class="cart-count-badge bg-indigo-500 text-xs rounded-full px-2 py-0.5">{{ $cartCount }}</span>
            </a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-gray-300 mt-20 py-12">
        <div class="max-w-7xl mx-auto px-4 text-sm">
            <p class="font-bold text-white text-lg mb-2">A-Boutik</p>
            <p class="text-gray-400">Votre boutique en ligne, toutes catégories.</p>
            <p class="mt-6 text-gray-500 text-xs">&copy; {{ date('Y') }} A-Boutik. Tous droits réservés.</p>
        </div>
    </footer>

</body>
</html>
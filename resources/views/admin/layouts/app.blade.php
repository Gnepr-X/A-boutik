<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Administration') - A-Boutik</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-gray-900 text-white flex flex-col">
            <div class="p-4 text-xl font-bold border-b border-gray-700">
                A-Boutik <span class="text-sm text-gray-400">Admin</span>
            </div>
            <nav class="flex-1 p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                class="block px-3 py-2 rounded {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : 'hover:bg-gray-800' }}">
                    Tableau de bord
                </a>
                <a href="{{ route('admin.categories.index') }}"
                class="block px-3 py-2 rounded {{ request()->routeIs('admin.categories.*') ? 'bg-gray-700' : 'hover:bg-gray-800' }}">
                    Catégories
                </a>
                <a href="{{ route('admin.products.index') }}"
                class="block px-3 py-2 rounded {{ request()->routeIs('admin.products.*') ? 'bg-gray-700' : 'hover:bg-gray-800' }}">
                    Produits
                </a>
                <a href="{{ route('admin.orders.index') }}"
                class="block px-3 py-2 rounded {{ request()->routeIs('admin.orders.*') ? 'bg-gray-700' : 'hover:bg-gray-800' }}">
                    Commandes
                    @php $pendingCount = \App\Models\Order::where('status', 'awaiting_validation')->count(); @endphp
                    @if ($pendingCount > 0)
                        <span class="bg-red-500 text-white text-xs rounded-full px-2 py-0.5 ml-1">{{ $pendingCount }}</span>
                    @endif
                </a>
            </nav>
            <div class="p-4 border-t border-gray-700">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-red-400 hover:text-red-300">
                        Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-6">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Page introuvable — A-Boutik</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen text-center px-4">
    <div>
        <p class="text-6xl font-extrabold text-gray-300">404</p>
        <h1 class="text-xl font-bold mt-4 mb-2">Page introuvable</h1>
        <p class="text-gray-500 mb-6">La page que vous cherchez n'existe pas ou n'est plus disponible.</p>
        <a href="{{ route('shop.home') }}" class="text-indigo-600 font-medium hover:underline">← Retour à la boutique</a>
    </div>
</body>
</html>
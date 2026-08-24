@extends('admin.layouts.app')

@section('title', 'Catégories')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Catégories</h1>
        <a href="{{ route('admin.categories.create') }}" class="bg-gray-900 text-white px-4 py-2 rounded-md text-sm">
            + Nouvelle catégorie
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="p-3">Image</th>
                    <th class="p-3">Nom</th>
                    <th class="p-3">Produits</th>
                    <th class="p-3">Statut</th>
                    <th class="p-3">Position</th>
                    <th class="p-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($categories as $category)
                    <tr>
                        <td class="p-3">
                            @if ($category->image)
                                <img src="{{ asset($category->image) }}" class="w-10 h-10 rounded object-cover">
                            @else
                                <div class="w-10 h-10 rounded bg-gray-200"></div>
                            @endif
                        </td>
                        <td class="p-3 font-medium">{{ $category->name }}</td>
                        <td class="p-3">{{ $category->products_count }}</td>
                        <td class="p-3">
                            @if ($category->is_active)
                                <span class="text-green-700 bg-green-100 px-2 py-0.5 rounded text-xs">Active</span>
                            @else
                                <span class="text-gray-600 bg-gray-100 px-2 py-0.5 rounded text-xs">Inactive</span>
                            @endif
                        </td>
                        <td class="p-3">{{ $category->position }}</td>
                        <td class="p-3 text-right space-x-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Supprimer cette catégorie ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-gray-500">Aucune catégorie.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
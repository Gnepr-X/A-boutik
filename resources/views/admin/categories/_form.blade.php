@php $category = $category ?? null; @endphp

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
           class="w-full border-gray-300 rounded-md">
    @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
    <textarea name="description" rows="3" class="w-full border-gray-300 rounded-md">{{ old('description', $category->description ?? '') }}</textarea>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
    @if ($category && $category->image)
        <img src="{{ asset($category->image) }}" class="w-16 h-16 rounded object-cover mb-2">
    @endif
    <input type="file" name="image" accept="image/*" class="w-full">
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Position (ordre d'affichage)</label>
    <input type="number" name="position" value="{{ old('position', $category->position ?? 0) }}" min="0"
           class="w-full border-gray-300 rounded-md">
</div>

<div class="flex items-center">
    <input type="checkbox" name="is_active" id="is_active" value="1"
           {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }} class="rounded">
    <label for="is_active" class="ml-2 text-sm text-gray-700">Catégorie active (visible sur la boutique)</label>
</div>
@extends('admin.layouts.app')

@section('title', 'Modifier catégorie')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Modifier : {{ $category->name }}</h1>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data"
          class="bg-white p-6 rounded-lg shadow max-w-xl space-y-4">
        @csrf @method('PUT')
        @include('admin.categories._form')

        <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded-md">Enregistrer</button>
    </form>
@endsection
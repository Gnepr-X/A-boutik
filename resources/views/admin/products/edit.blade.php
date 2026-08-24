@extends('admin.layouts.app')

@section('title', 'Modifier produit')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Modifier : {{ $product->name }}</h1>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" id="product-form"
          class="bg-white p-6 rounded-lg shadow space-y-6">
        @csrf @method('PUT')
        @include('admin.products._form')

        <button type="submit" class="bg-gray-900 text-white px-6 py-2 rounded-md">Enregistrer</button>
    </form>

    @include('admin.products._form_scripts')
@endsection
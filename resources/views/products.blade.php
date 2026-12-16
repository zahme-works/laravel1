@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <h1 class="text-2xl font-bold mb-4">
        Products
    </h1>

    {{-- Success message --}}
    @if (session('success'))
        <div class="p-3 mb-4 border rounded bg-green-100">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="p-3 mb-4 border rounded bg-red-100">
            <p class="font-bold mb-2">
                Please fix the following errors:
            </p>

            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Create and edit form --}}
    <form
        method="POST"
        action="{{ $product ? route('products.update', $product) : route('products.store') }}"
        class="max-w-md space-y-3 mb-8"
    >
        @csrf

        @if ($product)
            @method('PUT')
        @endif

        <h2 class="text-lg font-semibold">
            {{ $product ? 'Edit product' : 'Add product' }}
        </h2>

        <div>
            <label for="name" class="block mb-1">
                Product name
            </label>

            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name', $product->name ?? '') }}"
                class="w-full border rounded p-2"
            >

            @error('name')
                <p class="text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <label for="price" class="block mb-1">
                Price
            </label>

            <input
                id="price"
                type="number"
                name="price"
                step="0.01"
                min="0"
                value="{{ old('price', $product->price ?? '') }}"
                class="w-full border rounded p-2"
            >

            @error('price')
                <p class="text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <label for="stock" class="block mb-1">
                Stock
            </label>

            <input
                id="stock"
                type="number"
                name="stock"
                min="0"
                value="{{ old('stock', $product->stock ?? '') }}"
                class="w-full border rounded p-2"
            >

            @error('stock')
                <p class="text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <button
            type="submit"
            class="bg-blue-700 text-white rounded px-4 py-2"
        >
            {{ $product ? 'Update' : 'Save' }}
        </button>

        @if ($product)
            <a
                href="{{ route('products.index') }}"
                class="ml-2 underline"
            >
                Cancel
            </a>
        @endif
    </form>

    {{-- Products table --}}
    <table class="w-full text-left border">
        <thead>
            <tr class="border-b">
                <th class="p-2">ID</th>
                <th class="p-2">Name</th>
                <th class="p-2">Price</th>
                <th class="p-2">Stock</th>
                <th class="p-2">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $row)
                <tr class="border-b">
                    <td class="p-2">
                        {{ $row->id }}
                    </td>

                    <td class="p-2">
                        {{ $row->name }}
                    </td>

                    <td class="p-2">
                        {{ number_format((float) $row->price, 2) }}
                    </td>

                    <td class="p-2">
                        {{ $row->stock }}
                    </td>

                    <td class="p-2">
                        <div class="flex gap-3">
                            {{-- Edit --}}
                            <a
                                href="{{ route('products.edit', $row) }}"
                                class="underline"
                            >
                                Edit
                            </a>

                            {{-- Delete --}}
                            <form
                                method="POST"
                                action="{{ route('products.destroy', $row) }}"
                                onsubmit="return confirm('Delete this product?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="underline"
                                >
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-2">
                        No products yet.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

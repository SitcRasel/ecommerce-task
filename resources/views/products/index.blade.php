@php
    use Illuminate\Support\Str;
@endphp



<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Products
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- HEADER -->
            <div class="flex justify-between items-center mb-6 py-4">

                <a href="{{ route('products.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                    + Add Product
                </a>

            </div>

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- TABLE -->
            <div class="bg-white shadow rounded-lg overflow-hidden">

                <table class="w-full">

                    <thead class="bg-gray-100">

                        <tr>
                            <th class="p-4 text-left">Image</th>
                            <th class="p-4 text-left">Name</th>
                            <th class="p-4 text-left">Category</th>
                            <th class="p-4 text-left">Old Price</th>
                            <th class="p-4 text-left">New Price</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                    @forelse($products as $product)

                        <tr class="border-b text-center">

                            <!-- IMAGE -->
                            <td class="p-4">

                                @if($product->image)

                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         class="w-16 h-16 object-cover rounded">

                                @endif

                            </td>

                            <!-- NAME -->
                            <td class="p-4">
                                <div class="font-semibold">
                                    {{ $product->name }}
                                </div>

                                <div class="text-sm text-gray-500">
                                    {{ $product->slug }}
                                </div>
                            </td>

                            <!-- CATEGORY -->
                            <td class="p-4">
                                 {{ $product->category->parent->name ?? '-' }}<br>
                                <small>Subcategory:</small> {{ $product->category->name }}
                            </td>

                            <!-- OLD PRICE -->
                            <td class="p-4 text-red-500 line-through">
                                {{ $product->old_price }}
                            </td>

                            <!-- NEW PRICE -->
                            <td class="p-4 text-green-600 font-bold">
                                {{ $product->new_price }}
                            </td>

                            <!-- ACTIONS -->
                            <td class="p-4 text-right space-x-2">

                                   <a href="{{ route('products.show', $product) }}"
                                   class="text-black text-center px-3 py-1 rounded">
                                    View
                                </a>

                                <a href="{{ route('products.edit', $product) }}"
                                   class="text-black px-3 py-1 rounded">
                                    Edit
                                </a>

                                <form action="{{ route('products.destroy', $product) }}"
                                      method="POST"
                                      class="inline">

                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Delete product?')"
                                            class="text-black px-3 py-1 rounded">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">
                                No products found.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="mt-6">
                {{ $products->links() }}
            </div>

        </div>

    </div>

</x-app-layout>
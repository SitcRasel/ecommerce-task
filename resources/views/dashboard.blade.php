<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @forelse($products as $subcategoryName => $subcategoryProducts)

                <div class="mb-12 w-full">

                    {{-- Subcategory Title --}}
                    <h2 class="text-2xl font-bold text-gray-800 border-b pb-3 mb-6">
                        {{ $subcategoryName }}
                    </h2>

                    {{-- Product Grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 w-full">

                        @foreach($subcategoryProducts as $product)

                            <div class="bg-white border rounded-lg shadow hover:shadow-lg transition duration-300 overflow-hidden">

                                {{-- Product Image --}}
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="w-full h-52 object-cover"
                                >

                                {{-- Product Info --}}
                                <div class="p-4">

                                    <h3 class="text-lg font-semibold text-gray-800 truncate">
                                        {{ $product->name }}
                                    </h3>

                                    {{-- Prices --}}
                                    <div class="mt-2">
                                        @if($product->old_price)
                                            <span class="text-sm text-gray-400 line-through">
                                                ৳{{ number_format($product->old_price) }}
                                            </span>
                                        @endif

                                        <p class="text-green-600 font-bold text-lg">
                                            ৳{{ number_format($product->new_price) }}
                                        </p>
                                    </div>

                                    {{-- View Button --}}
                                    <a href="{{ route('products.show', $product->slug) }}"
                                       class="block mt-4 text-center bg-blue-600 hover:bg-blue-700 text-white py-2 rounded">
                                        View Details
                                    </a>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            @empty

                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg">No products found.</p>
                </div>

            @endforelse

        </div>
    </div>
</x-app-layout>
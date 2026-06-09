<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Product Details
        </h2>
    </x-slot>

    <div class="py-10 px-3">

        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl shadow overflow-hidden">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 p-8">

                    <!-- IMAGE -->
                    <div>

                        @if($product->image)

                            <img src="{{ asset('storage/' . $product->image) }}"
                                 class="w-full rounded-2xl object-cover">

                        @endif

                    </div>

                    <!-- CONTENT -->
                    <div class="px-4 py-2">

                        <!-- TITLE -->
                        <h1 class="text-4xl font-bold mb-4">
                            {{ $product->name }}
                        </h1>

                        <!-- CATEGORY -->
                        <div class="mb-2 text-gray-600">

                            <span class="font-semibold">
                                Category:
                            </span>

                            {{ $product->category->parent->name
                                ?? $product->category->name }}

                        </div>

                        <!-- SUBCATEGORY -->
                        <div class="mb-6 text-gray-600">

                            <span class="font-semibold">
                                Subcategory:
                            </span>

                            {{ $product->category->parent
                                ? $product->category->name
                                : '-' }}

                        </div>

                        <!-- PRICE -->
                        <div class="mb-6">

                            <span class="text-red-500 line-through text-xl mr-3">
                              <del> ৳ {{ $product->old_price }}</del>
                            </span>

                            <span class="text-green-600 font-bold text-3xl">
                                ৳ {{ $product->new_price }}
                            </span>

                        </div>

                        <!-- DESCRIPTION -->
                        <div>

                            <h3 class="text-xl font-bold mb-3">
                                Description
                            </h3>

                            <p class="text-gray-700 leading-7">
                                {{ $product->description }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
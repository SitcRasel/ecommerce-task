<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Product
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- VALIDATION ERRORS -->
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                    <ul class="list-disc pl-5">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>
                </div>
            @endif

            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('products.update', $product) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="space-y-6">

                    @csrf
                    @method('PUT')

                    <!-- PRODUCT NAME -->
                    <div>

                        <label class="block mb-2 font-medium">
                            Product Name
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name', $product->name) }}"
                               class="w-full border rounded-lg p-3"
                               placeholder="Enter product name">

                    </div>

                    <!-- CATEGORY -->
                    {{-- <div>

                        <label class="block mb-2 font-medium">
                            Category
                        </label>

                        <select name="category_id"
                                class="w-full border rounded-lg p-3">

                            <option value="">
                                Select Category
                            </option>

                            @foreach($categories as $cat)

                                <!-- PARENT CATEGORY -->
                                <option value="{{ $cat->id }}"
                                    {{ $product->category_id == $cat->id ? 'selected' : '' }}>

                                    {{ $cat->name }}

                                </option>

                                <!-- CHILD CATEGORY -->
                                @foreach($cat->children as $child)

                                    <option value="{{ $child->id }}"
                                        {{ $product->category_id == $child->id ? 'selected' : '' }}>

                                        ─ {{ $child->name }}

                                    </option>

                                @endforeach

                            @endforeach

                        </select>

                    </div> --}}

                    <!-- CATEGORY -->
<div>

    <label class="block mb-2 font-medium">
        Category
    </label>

    <select id="category"
            class="w-full border rounded-lg p-3">

        <option value="">
            Select Category
        </option>

        @foreach($categories as $category)

            <option value="{{ $category->id }}"
                {{ $product->category->parent_id == $category->id ? 'selected' : '' }}>

                {{ $category->name }}

            </option>

        @endforeach

    </select>

</div>

<!-- SUBCATEGORY -->
<div>

    <label class="block mb-2 font-medium">
        Subcategory
    </label>

    <select name="category_id"
            id="subcategory"
            class="w-full border rounded-lg p-3">

        <option value="">
            Select Subcategory
        </option>

        @foreach($subcategories as $subcategory)

            <option value="{{ $subcategory->id }}"
                {{ $product->category_id == $subcategory->id ? 'selected' : '' }}>

                {{ $subcategory->name }}

            </option>

        @endforeach

    </select>

</div>

                    <!-- DESCRIPTION -->
                    <div>

                        <label class="block mb-2 font-medium">
                            Description
                        </label>

                        <textarea name="description"
                                  rows="5"
                                  class="w-full border rounded-lg p-3"
                                  placeholder="Product description">{{ old('description', $product->description) }}</textarea>

                    </div>

                    <!-- EXISTING IMAGE -->
                    <div>

                        <label class="block mb-2 font-medium">
                            Current Product Image
                        </label>

                        @if($product->image)

                            <img src="{{ asset('storage/' . $product->image) }}"
                                 class="w-32 h-32 object-cover rounded border">

                        @else

                            <div class="text-gray-500">
                                No image uploaded
                            </div>

                        @endif

                    </div>

                    <!-- NEW IMAGE -->
                    <div>

                        <label class="block mb-2 font-medium">
                            Change Product Image
                        </label>

                        <input type="file"
                               name="image"
                               id="imageInput"
                               class="w-full border rounded-lg p-3">

                        <!-- LIVE PREVIEW -->
                        <img id="preview"
                             class="mt-4 w-32 h-32 object-cover rounded border hidden">

                    </div>

                    <!-- PRICES -->
                    <div class="grid grid-cols-2 gap-6">

                        <!-- OLD PRICE -->
                        <div>

                            <label class="block mb-2 font-medium">
                                Old Price
                            </label>

                            <input type="number"
                                   step="0.01"
                                   name="old_price"
                                   value="{{ old('old_price', $product->old_price) }}"
                                   class="w-full border rounded-lg p-3"
                                   placeholder="Old price">

                        </div>

                        <!-- NEW PRICE -->
                        <div>

                            <label class="block mb-2 font-medium">
                                New Price
                            </label>

                            <input type="number"
                                   step="0.01"
                                   name="new_price"
                                   value="{{ old('new_price', $product->new_price) }}"
                                   class="w-full border rounded-lg p-3"
                                   placeholder="New price">

                        </div>

                    </div>

                    <!-- BUTTON -->
                    <div>

                        <button type="submit"
                                class="bg-blue text-black px-6 py-3 rounded-lg">
                            Update Product
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- IMAGE LIVE PREVIEW -->
<script>

    // IMAGE PREVIEW
    document.getElementById('imageInput')
        .addEventListener('change', function () {

            let reader = new FileReader();

            reader.onload = function (e) {

                let preview = document.getElementById('preview');

                preview.src = e.target.result;

                preview.classList.remove('hidden');
            }

            reader.readAsDataURL(this.files[0]);

        });

    // CATEGORY → SUBCATEGORY
    document.getElementById('category')
        .addEventListener('change', function () {

            let categoryId = this.value;

            let subcategory =
                document.getElementById('subcategory');

            fetch('/subcategories/' + categoryId)

                .then(response => response.json())

                .then(data => {

                    // RESET
                    subcategory.innerHTML = '';

                    // IF HAS SUBCATEGORY
                    if (data.length > 0) {

                        subcategory.innerHTML =
                            '<option value="">Select Subcategory</option>';

                        data.forEach(function(item) {

                            subcategory.innerHTML += `
                                <option value="${item.id}">
                                    ${item.name}
                                </option>
                            `;

                        });

                    } else {

                        // NO SUBCATEGORY
                        // USE CATEGORY DIRECTLY

                        subcategory.innerHTML = `
                            <option value="${categoryId}" selected>
                                No subcategory available
                            </option>
                        `;

                    }

                });

        });

</script>

</x-app-layout>
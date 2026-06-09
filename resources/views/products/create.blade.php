<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Product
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

                <form action="{{ route('products.store') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="space-y-6">

                    @csrf

                    <!-- PRODUCT NAME -->
                    <div>
                        <label class="block mb-2 font-medium">Product Name</label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="w-full border rounded-lg p-3"
                               placeholder="Enter product name">

                    </div>

                    <!-- CATEGORY (WITH SUBCATEGORY DISPLAY) -->
                    {{-- <div>
                        <label class="block mb-2 font-medium">Category</label>

                        <select name="category_id"
                                class="w-full border rounded-lg p-3">

                            <option value="">Select Category</option>

                            @foreach($categories as $cat)

                                <!-- PARENT CATEGORY -->
                                <option value="{{ $cat->id }}">
                                    {{ $cat->name }}
                                </option>

                                <!-- CHILD CATEGORIES -->
                                @foreach($cat->children as $child)
                                    <option value="{{ $child->id }}">
                                        ─ {{ $child->name }}
                                    </option>
                                @endforeach

                            @endforeach

                        </select>

                    </div> --}}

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

                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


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

                    </select>

                </div>

                    <!-- DESCRIPTION -->
                    <div>
                        <label class="block mb-2 font-medium">Description</label>

                        <textarea name="description"
                                  rows="5"
                                  class="w-full border rounded-lg p-3"
                                  placeholder="Product description">{{ old('description') }}</textarea>
                    </div>

                    <!-- IMAGE UPLOAD -->
                    <div>
                        <label class="block mb-2 font-medium">Product Image</label>

                        <input type="file"
                               name="image"
                               id="imageInput"
                               class="w-full border rounded-lg p-3">

                        <!-- IMAGE PREVIEW -->
                        <img id="preview"
                             class="mt-4 w-32 h-32 object-cover rounded hidden">
                    </div>

                    <!-- PRICES -->
                    <div class="grid grid-cols-2 gap-6">

                        <div>
                            <label class="block mb-2 font-medium">Old Price</label>

                            <input type="number"
                                   step="0.01"
                                   name="old_price"
                                   value="{{ old('old_price') }}"
                                   class="w-full border rounded-lg p-3"
                                   placeholder="Old price">
                        </div>

                        <div>
                            <label class="block mb-2 font-medium">New Price</label>

                            <input type="number"
                                   step="0.01"
                                   name="new_price"
                                   value="{{ old('new_price') }}"
                                   class="w-full border rounded-lg p-3"
                                   placeholder="New price">
                        </div>

                    </div>

                    <!-- SUBMIT BUTTON -->
                    <div>
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                            Save Product
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- IMAGE PREVIEW SCRIPT -->
    <script>
        document.getElementById('imageInput').addEventListener('change', function (e) {

            let reader = new FileReader();

            reader.onload = function (e) {
                let preview = document.getElementById('preview');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }

            reader.readAsDataURL(this.files[0]);
        });
    </script>

    <script>

document.getElementById('category')
    .addEventListener('change', function () {

        let categoryId = this.value;

        fetch('/subcategories/' + categoryId)

            .then(response => response.json())

            .then(data => {

                let subcategory = document.getElementById('subcategory');

                subcategory.innerHTML =
                    '<option value="">Select Subcategory</option>';

                data.forEach(function(item) {

                    subcategory.innerHTML += `
                        <option value="${item.id}">
                            ${item.name}
                        </option>
                    `;

                });

            });

    });

</script>

</x-app-layout>
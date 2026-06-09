<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Create Category
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('categories.store') }}"
                      method="POST"
                      class="space-y-6">

                    @csrf

                    <div>
                        <label class="block mb-2 font-medium">
                            Name
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="w-full border rounded-lg p-3">

                        @error('name')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">
                            Parent Category
                        </label>

                        <select name="parent_id"
                                class="w-full border rounded-lg p-3">

                            <option value="">
                                Main Category
                            </option>

                            @foreach($parents as $parent)

                                <option value="{{ $parent->id }}">
                                    {{ $parent->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>
                    

                    <button class="bg-blue-600 text-white px-6 py-3 rounded-lg">
                        Save Category
                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>
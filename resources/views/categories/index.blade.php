<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Categories
        </h2>
    </x-slot>

    @if(session('error'))

    <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
        {{ session('error') }}
    </div>

@endif

    <div class="py-8">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-6 ms-auto py-4">

                <a href="{{ route('categories.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                    Add Category
                </a>

            </div>

            <div class="bg-white shadow rounded-lg overflow-hidden">

                <table class="w-full">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4 text-left">Name</th>
                            <th class="p-4 text-left">Parent</th>
                            <th class="p-4 text-left">Slug</th>
                            <th class="p-4 text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    @foreach($categories as $category)

                        <tr class="border-b text-center">

                            <td class="p-4">
                                {{ $category->name }}
                            </td>

                            <td class="p-4">
                                {{ $category->parent->name ?? 'Main Category' }}
                            </td>

                            <td class="p-4">
                                {{ $category->slug }}
                            </td>

                            <td class="p-4 text-right">

                                <a href="{{ route('categories.edit', $category) }}"
                                   class="bg-yellow-500 text-black px-3 py-1 rounded">
                                    Edit
                                </a>

                                  <form action="{{ route('categories.destroy', $category) }}"
                                      method="POST"
                                      class="inline">

                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Delete category?')"
                                            class="text-black px-3 py-1 rounded">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Category</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm">Name</label>
                            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="border rounded w-full px-2 py-1" required />
                            @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm">Description</label>
                            <textarea name="description" class="border rounded w-full px-2 py-1">{{ old('description', $category->description) }}</textarea>
                        </div>
                        <div>
                            <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                            <a href="{{ route('categories.index') }}" class="ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

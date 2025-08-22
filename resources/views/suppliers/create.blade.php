<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Supplier</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm">Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="border rounded w-full px-2 py-1" required />
                        </div>
                        <div>
                            <label class="block text-sm">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="border rounded w-full px-2 py-1" />
                        </div>
                        <div>
                            <label class="block text-sm">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="border rounded w-full px-2 py-1" />
                        </div>
                        <div>
                            <label class="block text-sm">Address</label>
                            <textarea name="address" class="border rounded w-full px-2 py-1">{{ old('address') }}</textarea>
                        </div>
                        <div>
                            <button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
                            <a href="{{ route('suppliers.index') }}" class="ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Supplier</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm">Name</label>
                            <input type="text" name="name" value="{{ old('name', $supplier->name) }}" class="border rounded w-full px-2 py-1" required />
                        </div>
                        <div>
                            <label class="block text-sm">Email</label>
                            <input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="border rounded w-full px-2 py-1" />
                        </div>
                        <div>
                            <label class="block text-sm">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" class="border rounded w-full px-2 py-1" />
                        </div>
                        <div>
                            <label class="block text-sm">Address</label>
                            <textarea name="address" class="border rounded w-full px-2 py-1">{{ old('address', $supplier->address) }}</textarea>
                        </div>
                        <div>
                            <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
                            <a href="{{ route('suppliers.index') }}" class="ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

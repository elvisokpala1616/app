<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Customer</h2>
    </x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <x-flash />
            <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block">Name</label>
                    <input name="name" value="{{ old('name', $customer->name) }}" class="border rounded w-full p-2" required>
                </div>
                <div>
                    <label class="block">Email</label>
                    <input name="email" type="email" value="{{ old('email', $customer->email) }}" class="border rounded w-full p-2">
                </div>
                <div>
                    <label class="block">Phone</label>
                    <input name="phone" value="{{ old('phone', $customer->phone) }}" class="border rounded w-full p-2">
                </div>
                <div>
                    <label class="block">Address</label>
                    <input name="address" value="{{ old('address', $customer->address) }}" class="border rounded w-full p-2">
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('customers.index') }}" class="px-4 py-2">Cancel</a>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

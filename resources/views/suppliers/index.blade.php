<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Suppliers</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between mb-4">
                        <form method="get" class="flex gap-2">
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." class="border rounded px-2 py-1"/>
                            <button class="px-3 py-1 bg-gray-100 rounded">Filter</button>
                        </form>
                        <a href="{{ route('suppliers.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">New</a>
                    </div>

                    <x-flash />

                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-2">Name</th>
                                <th class="py-2">Email</th>
                                <th class="py-2">Phone</th>
                                <th class="py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($suppliers as $supplier)
                                <tr class="border-b">
                                    <td class="py-2">{{ $supplier->name }}</td>
                                    <td class="py-2">{{ $supplier->email }}</td>
                                    <td class="py-2">{{ $supplier->phone }}</td>
                                    <td class="py-2">
                                        <a href="{{ route('suppliers.edit', $supplier) }}" class="text-blue-600">Edit</a>
                                        <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Delete?')" class="text-red-600 ml-2">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $suppliers->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

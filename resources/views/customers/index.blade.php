<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Customers</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-4 flex justify-between">
            <a href="{{ route('customers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">New Customer</a>
            @if (session('status'))
                <div class="text-green-600">{{ session('status') }}</div>
            @endif
        </div>
        <div class="bg-white shadow sm:rounded-lg p-4">
            <table class="min-w-full">
                <thead>
                    <tr class="text-left border-b">
                        <th class="py-2">Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $c)
                        <tr class="border-b">
                            <td class="py-2">{{ $c->name }}</td>
                            <td>{{ $c->email }}</td>
                            <td>{{ $c->phone }}</td>
                            <td class="text-right">
                                <a href="{{ route('customers.edit', $c) }}" class="text-blue-600">Edit</a>
                                <form action="{{ route('customers.destroy', $c) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Delete customer?')" class="text-red-600 ml-2">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $customers->links() }}</div>
        </div>
    </div>
</x-app-layout>

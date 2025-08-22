<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Products</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-4 flex justify-between">
            <a href="{{ route('products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">New Product</a>
            @if (session('status'))
                <div class="text-green-600">{{ session('status') }}</div>
            @endif
        </div>
        <div class="bg-white shadow sm:rounded-lg p-4">
            <table class="min-w-full">
                <thead>
                    <tr class="text-left border-b">
                        <th class="py-2">SKU</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th class="text-right">Price</th>
                        <th class="text-right">Stock</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                        <tr class="border-b">
                            <td class="py-2">{{ $p->sku }}</td>
                            <td>{{ $p->name }}</td>
                            <td>{{ optional($p->category)->name }}</td>
                            <td class="text-right">{{ number_format($p->sell_price, 2) }}</td>
                            <td class="text-right">{{ $p->stock }}</td>
                            <td class="text-right">
                                <a href="{{ route('products.edit', $p) }}" class="text-blue-600">Edit</a>
                                <form action="{{ route('products.destroy', $p) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Delete product?')" class="text-red-600 ml-2">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $products->links() }}</div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Purchases</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between mb-4">
                        <div></div>
                        <a href="{{ route('purchases.create') }}" class="px-3 py-2 bg-blue-600 text-white rounded">New Purchase</a>
                    </div>

                    <x-flash />
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-2">Date</th>
                                <th class="py-2">Supplier</th>
                                <th class="py-2">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchases as $p)
                                <tr class="border-b">
                                    <td class="py-2">{{ $p->created_at->format('Y-m-d H:i') }}</td>
                                    <td class="py-2">{{ optional($p->supplier)->name }}</td>
                                    <td class="py-2">$ {{ number_format($p->total,2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $purchases->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

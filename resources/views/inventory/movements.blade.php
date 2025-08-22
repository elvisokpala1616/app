<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inventory Movements</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-2">Date</th>
                                <th class="py-2">Product</th>
                                <th class="py-2">Type</th>
                                <th class="py-2">Qty</th>
                                <th class="py-2">Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($movements as $m)
                                <tr class="border-b">
                                    <td class="py-2">{{ $m->created_at->format('Y-m-d H:i') }}</td>
                                    <td class="py-2">{{ optional($m->product)->name }}</td>
                                    <td class="py-2">{{ ucfirst($m->type) }}</td>
                                    <td class="py-2">{{ $m->quantity }}</td>
                                    <td class="py-2">{{ $m->note }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $movements->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

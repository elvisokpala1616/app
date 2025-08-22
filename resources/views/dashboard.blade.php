<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded shadow">
                <div class="text-sm text-gray-500">Products</div>
                <div class="text-3xl font-semibold">{{ \App\Models\Product::count() }}</div>
            </div>
            <div class="bg-white p-6 rounded shadow">
                <div class="text-sm text-gray-500">Customers</div>
                <div class="text-3xl font-semibold">{{ \App\Models\Customer::count() }}</div>
            </div>
            <div class="bg-white p-6 rounded shadow">
                <div class="text-sm text-gray-500">Suppliers</div>
                <div class="text-3xl font-semibold">{{ \App\Models\Supplier::count() }}</div>
            </div>
            <div class="bg-white p-6 rounded shadow md:col-span-3">
                <h3 class="font-semibold mb-2">Recent Sales</h3>
                @php($sales = \App\Models\Sale::with('customer')->orderByDesc('id')->limit(10)->get())
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-1">Date</th>
                            <th class="text-left py-1">Customer</th>
                            <th class="text-right py-1">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sales as $s)
                            <tr class="border-b">
                                <td class="py-1">{{ $s->created_at->format('Y-m-d H:i') }}</td>
                                <td class="py-1">{{ optional($s->customer)->name ?? 'Walk-in' }}</td>
                                <td class="text-right py-1">$ {{ number_format($s->total,2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

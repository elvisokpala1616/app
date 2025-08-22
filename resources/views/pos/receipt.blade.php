<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Receipt #{{ $sale->id }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <div class="mb-4">
                    <div class="font-semibold">Customer: {{ optional($sale->customer)->name ?? 'Walk-in' }}</div>
                    <div>Date: {{ $sale->created_at->format('Y-m-d H:i') }}</div>
                </div>
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-1">Item</th>
                            <th class="text-right py-1">Qty</th>
                            <th class="text-right py-1">Price</th>
                            <th class="text-right py-1">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->items as $it)
                            <tr class="border-b">
                                <td class="py-1">{{ $it->product->name }}</td>
                                <td class="text-right py-1">{{ $it->quantity }}</td>
                                <td class="text-right py-1">$ {{ number_format($it->unit_price,2) }}</td>
                                <td class="text-right py-1">$ {{ number_format($it->total,2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-3 text-right">
                    <div>Subtotal: $ {{ number_format($sale->subtotal,2) }}</div>
                    <div>Tax: $ {{ number_format($sale->tax,2) }}</div>
                    <div class="font-semibold">Total: $ {{ number_format($sale->total,2) }}</div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('pos.index') }}" class="px-4 py-2 bg-blue-600 text-white rounded">New Sale</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

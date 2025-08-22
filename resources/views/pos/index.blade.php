<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Point of Sale</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 bg-white p-4 rounded shadow">
                <form method="get" class="mb-4">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products by name or SKU" class="border rounded w-full px-3 py-2" />
                </form>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                    @foreach($products as $p)
                        <form method="post" action="{{ route('pos.add') }}" class="border rounded p-2">
                            @csrf
                            <div class="font-semibold">{{ $p->name }}</div>
                            <div class="text-sm text-gray-500">{{ $p->sku }}</div>
                            <div class="mt-2">{{ \App\Models\Setting::get('local.currency_symbol', '$') }} {{ number_format($p->sell_price,2) }}</div>
                            <input type="hidden" name="product_id" value="{{ $p->id }}" />
                            <button class="mt-2 w-full bg-blue-600 text-white rounded py-1">Add</button>
                        </form>
                    @endforeach
                </div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <x-flash />
                <h3 class="font-semibold mb-2">Cart</h3>
                <div class="space-y-2 max-h-96 overflow-auto">
                    @php($total = 0)
                    @foreach($cart as $row)
                        @php($line = $row['price'] * $row['quantity'])
                        @php($total += $line)
                        <form method="post" action="{{ route('pos.update', $row['id']) }}" class="flex justify-between items-center border-b pb-1">
                            @csrf @method('PUT')
                            <div>
                                <div>{{ $row['name'] }}</div>
                                <div class="text-sm text-gray-500">{{ \App\Models\Setting::get('local.currency_symbol', '$') }} {{ number_format($row['price'],2) }}</div>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="number" name="quantity" min="0" value="{{ $row['quantity'] }}" class="w-16 border rounded px-2 py-1" />
                                <button class="px-2 py-1 bg-gray-100 rounded">Update</button>
                                <div class="w-20 text-right">{{ \App\Models\Setting::get('local.currency_symbol', '$') }} {{ number_format($line,2) }}</div>
                            </div>
                        </form>
                    @endforeach
                </div>
                @php($taxRate = (float) (\App\Models\Setting::get('tax.rate', 0)))
                @php($tax = round($total * ($taxRate/100), 2))
                <div class="mt-3 text-sm flex justify-between">
                    <span>Subtotal</span>
                    <span>{{ \App\Models\Setting::get('local.currency_symbol', '$') }} {{ number_format($total,2) }}</span>
                </div>
                <div class="text-sm flex justify-between">
                    <span>Tax ({{ number_format($taxRate,2) }}%)</span>
                    <span>{{ \App\Models\Setting::get('local.currency_symbol', '$') }} {{ number_format($tax,2) }}</span>
                </div>
                <div class="font-semibold flex justify-between">
                    <span>Grand Total</span>
                    <span>{{ \App\Models\Setting::get('local.currency_symbol', '$') }} {{ number_format($total + $tax,2) }}</span>
                </div>
                <form method="post" action="{{ route('pos.checkout') }}" class="mt-4 space-y-2">
                    @csrf
                    <div>
                        <label class="block text-sm">Customer</label>
                        <select name="customer_id" class="border rounded w-full px-2 py-1">
                            <option value="">Walk-in</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm">Payment Method</label>
                        <select name="payment_method" class="border rounded w-full px-2 py-1" required>
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="mobile">Mobile</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm">Amount Paid</label>
                        <input type="number" step="0.01" min="0" name="amount_paid" value="{{ number_format($total + round($total * ((float)(\App\Models\Setting::get('tax.rate', 0))/100), 2), 2, '.', '') }}" class="border rounded w-full px-2 py-1" required />
                    </div>
                    <div class="flex gap-2">
                        <button class="px-4 py-2 bg-green-600 text-white rounded">Checkout</button>
                        <a href="{{ route('pos.clear') }}" class="px-4 py-2 bg-gray-200 rounded">Clear</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Purchase</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('purchases.store') }}" id="purchase-form" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm">Supplier</label>
                                <select name="supplier_id" class="border rounded w-full px-2 py-1" required>
                                    @foreach($suppliers as $id => $name)
                                        <option value="{{ $id }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm">Reference</label>
                                <input type="text" name="reference" class="border rounded w-full px-2 py-1" />
                            </div>
                        </div>

                        <div class="mt-4">
                            <h3 class="font-semibold mb-2">Items</h3>
                            <div id="items" class="space-y-2"></div>
                            <button type="button" id="add-item" class="mt-2 px-3 py-1 bg-gray-100 rounded">+ Add Item</button>
                        </div>

                        <div class="text-right font-semibold">
                            Total: $ <span id="total">0.00</span>
                        </div>

                        <div>
                            <button class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
                            <a href="{{ route('purchases.index') }}" class="ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <template id="item-template">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-2 item-row">
            <div class="md:col-span-2">
                <select name="items[IDX][product_id]" class="border rounded w-full px-2 py-1" required>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}">{{ $prod->name }} ({{ $prod->sku }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <input type="number" min="1" step="1" name="items[IDX][quantity]" value="1" class="border rounded w-full px-2 py-1 qty" required />
            </div>
            <div>
                <input type="number" min="0" step="0.01" name="items[IDX][unit_cost]" value="0.00" class="border rounded w-full px-2 py-1 cost" required />
            </div>
            <div class="flex items-center justify-between">
                <div>$ <span class="line-total">0.00</span></div>
                <button type="button" class="text-red-600 remove">Remove</button>
            </div>
        </div>
    </template>

    <script>
        const container = document.getElementById('items');
        const tmpl = document.getElementById('item-template').innerHTML;
        const totalEl = document.getElementById('total');
        document.getElementById('add-item').addEventListener('click', () => addRow());
        function addRow(){
            const idx = container.querySelectorAll('.item-row').length;
            const html = tmpl.replaceAll('IDX', idx);
            const wrap = document.createElement('div');
            wrap.innerHTML = html.trim();
            const row = wrap.firstChild;
            container.appendChild(row);
            bindRow(row);
            compute();
        }
        function bindRow(row){
            const qty = row.querySelector('.qty');
            const cost = row.querySelector('.cost');
            const total = row.querySelector('.line-total');
            const removeBtn = row.querySelector('.remove');
            function line(){ return (parseFloat(qty.value || 0) * parseFloat(cost.value || 0)); }
            function update(){ total.textContent = line().toFixed(2); compute(); }
            qty.addEventListener('input', update);
            cost.addEventListener('input', update);
            removeBtn.addEventListener('click', () => { row.remove(); compute(); });
            update();
        }
        function compute(){
            let grand = 0;
            container.querySelectorAll('.item-row').forEach(r => {
                const qty = parseFloat(r.querySelector('.qty').value || 0);
                const cost = parseFloat(r.querySelector('.cost').value || 0);
                grand += qty*cost;
            });
            totalEl.textContent = grand.toFixed(2);
        }
        // init first row
        addRow();
    </script>
</x-app-layout>

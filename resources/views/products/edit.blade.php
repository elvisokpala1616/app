<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Product</h2>
    </x-slot>
    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg p-6">
            <x-flash />
            <form method="POST" action="{{ route('products.update', $product) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block">SKU</label>
                    <input name="sku" value="{{ old('sku', $product->sku) }}" class="border rounded w-full p-2" required>
                    @error('sku')<div class="text-red-600">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="block">Name</label>
                    <input name="name" value="{{ old('name', $product->name) }}" class="border rounded w-full p-2" required>
                    @error('name')<div class="text-red-600">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="block">Category</label>
                    <select name="category_id" class="border rounded w-full p-2">
                        <option value="">-- None --</option>
                        @foreach($categories as $id => $name)
                            <option value="{{ $id }}" @selected(old('category_id',$product->category_id)==$id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block">Description</label>
                    <textarea name="description" class="border rounded w-full p-2">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block">Cost</label>
                        <input name="cost_price" type="number" step="0.01" value="{{ old('cost_price',$product->cost_price) }}" class="border rounded w-full p-2">
                    </div>
                    <div>
                        <label class="block">Price</label>
                        <input name="sell_price" type="number" step="0.01" value="{{ old('sell_price',$product->sell_price) }}" class="border rounded w-full p-2" required>
                    </div>
                    <div>
                        <label class="block">Reorder Level</label>
                        <input name="reorder_level" type="number" step="1" value="{{ old('reorder_level',$product->reorder_level) }}" class="border rounded w-full p-2">
                    </div>
                    <div>
                        <label class="block">Stock</label>
                        <input name="stock" type="number" step="1" value="{{ old('stock',$product->stock) }}" class="border rounded w-full p-2">
                    </div>
                    <div class="flex items-center space-x-2">
                        <input id="is_active" name="is_active" type="checkbox" value="1" class="" @checked(old('is_active',$product->is_active))>
                        <label for="is_active">Active</label>
                    </div>
                </div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('products.index') }}" class="px-4 py-2">Cancel</a>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

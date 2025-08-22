<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <x-flash />
                <form method="post" action="{{ route('settings.update') }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div>
                        <h3 class="font-semibold text-lg mb-2">General</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm">Store Name</label>
                                <input type="text" name="store.name" value="{{ old('store.name', $settings['store.name']) }}" class="border rounded w-full px-3 py-2" />
                            </div>
                            <div>
                                <label class="block text-sm">Email</label>
                                <input type="email" name="store.email" value="{{ old('store.email', $settings['store.email']) }}" class="border rounded w-full px-3 py-2" />
                            </div>
                            <div>
                                <label class="block text-sm">Phone</label>
                                <input type="text" name="store.phone" value="{{ old('store.phone', $settings['store.phone']) }}" class="border rounded w-full px-3 py-2" />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm">Address</label>
                                <textarea name="store.address" rows="2" class="border rounded w-full px-3 py-2">{{ old('store.address', $settings['store.address']) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-semibold text-lg mb-2">Localization</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm">Currency Symbol</label>
                                <input type="text" name="local.currency_symbol" value="{{ old('local.currency_symbol', $settings['local.currency_symbol']) }}" class="border rounded w-full px-3 py-2" />
                            </div>
                            <div>
                                <label class="block text-sm">Timezone</label>
                                <input type="text" name="local.timezone" value="{{ old('local.timezone', $settings['local.timezone']) }}" class="border rounded w-full px-3 py-2" />
                            </div>
                            <div>
                                <label class="block text-sm">Date Format</label>
                                <input type="text" name="local.date_format" value="{{ old('local.date_format', $settings['local.date_format']) }}" class="border rounded w-full px-3 py-2" />
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-semibold text-lg mb-2">Tax</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm">Tax Rate (%)</label>
                                <input type="number" step="0.01" min="0" name="tax.rate" value="{{ old('tax.rate', $settings['tax.rate']) }}" class="border rounded w-full px-3 py-2" />
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-semibold text-lg mb-2">Receipt</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm">Header</label>
                                <textarea name="pos.receipt_header" rows="2" class="border rounded w-full px-3 py-2">{{ old('pos.receipt_header', $settings['pos.receipt_header']) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm">Footer</label>
                                <textarea name="pos.receipt_footer" rows="3" class="border rounded w-full px-3 py-2">{{ old('pos.receipt_footer', $settings['pos.receipt_footer']) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button class="px-4 py-2 bg-blue-600 text-white rounded">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

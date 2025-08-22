<?php

namespace Database\Seeders;

use App\Models\{Category, Product, Customer, Supplier, Sale, SaleItem, Payment, Purchase, PurchaseItem, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Setting;

class SampleSeeder extends Seeder
{
    public function run(): void
    {
        // Default settings
        $defaults = [
            'store.name' => 'My Store',
            'store.address' => "123 Demo St, City",
            'store.phone' => '+1 555 0100',
            'store.email' => 'store@example.com',
            'local.currency_symbol' => '$',
            'local.timezone' => 'UTC',
            'local.date_format' => 'Y-m-d H:i',
            'tax.rate' => 0,
            'pos.receipt_header' => 'Thank you for your purchase!',
            'pos.receipt_footer' => 'No refunds after 30 days.',
        ];
        foreach ($defaults as $k => $v) {
            Setting::updateOrCreate(['key' => $k], ['value' => $v]);
        }

        // Admin user
        User::query()->firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => Hash::make('password')]
        );

        // Core reference data
        Category::factory()->count(5)->create();
        Supplier::factory()->count(5)->create();
        Customer::factory()->count(10)->create();
        Product::factory()->count(25)->create();

        // Purchases (increase stock)
        foreach (range(1, 5) as $i) {
            DB::transaction(function () {
                $purchase = Purchase::create([
                    'supplier_id' => Supplier::inRandomOrder()->value('id'),
                    'subtotal' => 0, 'discount' => 0, 'tax' => 0, 'total' => 0,
                ]);
                $items = Product::inRandomOrder()->take(rand(3, 6))->get();
                $subtotal = 0;
                foreach ($items as $product) {
                    $qty = rand(5, 20);
                    $unit = $product->cost_price ?: rand(1, 10);
                    $line = $qty * $unit;
                    PurchaseItem::create([
                        'purchase_id' => $purchase->id,
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'unit_cost' => $unit,
                        'total' => $line,
                    ]);
                    // adjust stock
                    $product->increment('stock', $qty);
                    \App\Models\InventoryMovement::create([
                        'product_id' => $product->id,
                        'type' => 'in',
                        'quantity' => $qty,
                        'unit_cost' => $unit,
                        'note' => 'Purchase',
                    ]);
                    $subtotal += $line;
                }
                $purchase->update(['subtotal' => $subtotal, 'total' => $subtotal]);
            });
        }

        // Sales
        foreach (range(1, 10) as $i) {
            DB::transaction(function () {
                $sale = Sale::create([
                    'customer_id' => Customer::inRandomOrder()->value('id'),
                    'subtotal' => 0, 'discount' => 0, 'tax' => 0, 'total' => 0,
                    'status' => 'paid',
                ]);
                $items = Product::where('stock', '>', 0)->inRandomOrder()->take(rand(2, 5))->get();
                $subtotal = 0;
                foreach ($items as $product) {
                    $qty = rand(1, min(5, $product->stock));
                    $unit = $product->sell_price;
                    $line = $qty * $unit;
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'unit_price' => $unit,
                        'discount' => 0,
                        'total' => $line,
                    ]);
                    // adjust stock
                    $product->decrement('stock', $qty);
                    \App\Models\InventoryMovement::create([
                        'product_id' => $product->id,
                        'type' => 'out',
                        'quantity' => $qty,
                        'unit_cost' => $product->cost_price,
                        'note' => 'Sale',
                    ]);
                    $subtotal += $line;
                }
                $sale->update(['subtotal' => $subtotal, 'total' => $subtotal]);
                Payment::create([
                    'sale_id' => $sale->id,
                    'method' => 'cash',
                    'amount' => $subtotal,
                ]);
            });
        }
    }
}

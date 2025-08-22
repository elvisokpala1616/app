<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('supplier')->orderByDesc('id')->paginate(15);
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->pluck('name','id');
        $products = Product::orderBy('name')->get();
        return view('purchases.create', compact('suppliers','products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => ['required','exists:suppliers,id'],
            'items' => ['required','array','min:1'],
            'items.*.product_id' => ['required','exists:products,id'],
            'items.*.quantity' => ['required','integer','min:1'],
            'items.*.unit_cost' => ['required','numeric','min:0'],
            'reference' => ['nullable','string','max:255']
        ]);

        $subtotal = collect($data['items'])->sum(fn($i) => $i['quantity'] * $i['unit_cost']);
        $discount = 0; $tax = 0; $total = $subtotal - $discount + $tax;

        DB::transaction(function() use ($data, $subtotal, $discount, $tax, $total, &$purchase) {
            $purchase = Purchase::create([
                'supplier_id' => $data['supplier_id'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $total,
                'reference' => $data['reference'] ?? null,
            ]);

            foreach($data['items'] as $row){
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $row['product_id'],
                    'quantity' => $row['quantity'],
                    'unit_cost' => $row['unit_cost'],
                    'total' => $row['quantity'] * $row['unit_cost'],
                ]);
                $product = Product::find($row['product_id']);
                $product->increment('stock', $row['quantity']);
                InventoryMovement::create([
                    'product_id' => $row['product_id'],
                    'type' => 'in',
                    'quantity' => $row['quantity'],
                    'unit_cost' => $row['unit_cost'],
                    'note' => 'Purchase #'.$purchase->id,
                ]);
            }
        });

        return redirect()->route('purchases.index')->with('status','Purchase recorded');
    }
}

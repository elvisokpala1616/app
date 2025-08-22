<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Payment;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $products = Product::query()
            ->when($q, fn($query) => $query->where('name','like',"%$q%")
                ->orWhere('sku','like',"%$q%"))
            ->where('is_active', true)
            ->orderBy('name')
            ->limit(50)
            ->get();
        $customers = Customer::orderBy('name')->limit(50)->get();
        $cart = session('cart', []);
        return view('pos.index', compact('products','customers','cart'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required','exists:products,id'],
            'quantity' => ['nullable','integer','min:1']
        ]);
        $product = Product::findOrFail($data['product_id']);
        $qty = $data['quantity'] ?? 1;
        $cart = session('cart', []);
        if(isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $qty;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->sell_price,
                'quantity' => $qty
            ];
        }
        session(['cart' => $cart]);
        return back()->with('status','Added to cart');
    }

    public function updateItem(Request $request, int $productId)
    {
        $data = $request->validate([
            'quantity' => ['required','integer','min:0']
        ]);
        $cart = session('cart', []);
        if(isset($cart[$productId])){
            if($data['quantity'] === 0){
                unset($cart[$productId]);
            } else {
                $cart[$productId]['quantity'] = $data['quantity'];
            }
            session(['cart' => $cart]);
        }
        return back();
    }

    public function clear()
    {
        session()->forget('cart');
        return back();
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['nullable','exists:customers,id'],
            'payment_method' => ['required','string','max:50'],
            'amount_paid' => ['required','numeric','min:0']
        ]);

        $cart = session('cart', []);
        if(empty($cart)) return back()->with('status','Cart is empty');

        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        $discount = 0;
        $taxRate = (float) (\App\Models\Setting::get('tax.rate', 0));
        $tax = round($subtotal * ($taxRate/100), 2);
        $total = $subtotal - $discount + $tax;

        DB::transaction(function() use ($data, $cart, $subtotal, $discount, $tax, $total, &$sale){
            $sale = Sale::create([
                'customer_id' => $data['customer_id'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $total,
                'status' => 'paid'
            ]);

            foreach($cart as $row){
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $row['id'],
                    'quantity' => $row['quantity'],
                    'unit_price' => $row['price'],
                    'discount' => 0,
                    'total' => $row['price'] * $row['quantity'],
                ]);

                // reduce stock and log movement
                $product = Product::find($row['id']);
                $product->decrement('stock', $row['quantity']);
                InventoryMovement::create([
                    'product_id' => $row['id'],
                    'type' => 'out',
                    'quantity' => $row['quantity'],
                    'unit_cost' => $product->cost_price ?? 0,
                    'note' => 'Sale #'.$sale->id,
                ]);
            }

            Payment::create([
                'sale_id' => $sale->id,
                'method' => $data['payment_method'],
                'amount' => $data['amount_paid'],
                'reference' => null,
            ]);
        });

        session()->forget('cart');
        return redirect()->route('pos.receipt', $sale)->with('status','Sale completed');
    }

    public function receipt(Sale $sale)
    {
        $sale->load('items.product','payments','customer');
        return view('pos.receipt', compact('sale'));
    }
}

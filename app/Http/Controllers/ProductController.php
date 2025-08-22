<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderByDesc('id')->paginate(15);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->pluck('name','id');
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['nullable','exists:categories,id'],
            'sku' => ['required','string','max:255','unique:products,sku'],
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'cost_price' => ['nullable','numeric','min:0'],
            'sell_price' => ['required','numeric','min:0'],
            'reorder_level' => ['nullable','integer','min:0'],
            'stock' => ['nullable','integer','min:0'],
            'is_active' => ['boolean'],
        ]);
        Product::create($data);
        return redirect()->route('products.index')->with('status','Product created');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->pluck('name','id');
        return view('products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => ['nullable','exists:categories,id'],
            'sku' => ['required','string','max:255','unique:products,sku,'.$product->id],
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'cost_price' => ['nullable','numeric','min:0'],
            'sell_price' => ['required','numeric','min:0'],
            'reorder_level' => ['nullable','integer','min:0'],
            'stock' => ['nullable','integer','min:0'],
            'is_active' => ['boolean'],
        ]);
        $product->update($data);
        return redirect()->route('products.index')->with('status','Product updated');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('status','Product deleted');
    }
}

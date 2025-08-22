<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;

class InventoryController extends Controller
{
    public function movements()
    {
        $movements = InventoryMovement::with('product')->orderByDesc('id')->paginate(20);
        return view('inventory.movements', compact('movements'));
    }
}

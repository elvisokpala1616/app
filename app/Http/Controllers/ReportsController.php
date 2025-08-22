<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function sales()
    {
        $days = 14;
        $from = now()->subDays($days);
        $rows = Sale::select(DB::raw('DATE(created_at) as d'), DB::raw('SUM(total) as total'), DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', $from)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('d')
            ->get();
        $grand = $rows->sum('total');
        return view('reports.sales', compact('rows','grand','days'));
    }

    public function inventory()
    {
        $products = Product::orderBy('name')->get(['id','name','sku','stock','cost_price']);
        $grand = $products->sum(fn($p) => ($p->stock ?? 0) * ($p->cost_price ?? 0));
        return view('reports.inventory', compact('products','grand'));
    }
}

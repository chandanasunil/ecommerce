<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductViewController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // Filter: Min Price
        if ($request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }

        // Filter: Max Price
        if ($request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter: Only available stock
        if ($request->available == '1') {
            $query->where('stock', '>', 0);
        }

        $products = $query->get();

        return view('user.home', compact('products'));
    }
}

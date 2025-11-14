<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // View Cart
    public function index()
    {
        $items = Cart::with('product')->where('user_id', Auth::id())->get();
        return view('cart.index', compact('items'));
    }

    // Add to Cart
        public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'quantity' => 'sometimes|integer|min:1'
        ]);

        $quantity = $request->input('quantity', 1);

        $cart = Cart::firstOrNew([
            'user_id' => Auth::id(),
            'product_id' => $id,
        ]);

        $cart->quantity += $quantity;

        if ($cart->quantity > $product->stock) {
            return back()->with('error', 'Only ' . $product->stock . ' available.');
        }

        $cart->save();

        return back()->with('success', 'Product added to cart.');
    }

    // Update Cart
    public function update(Request $request, $id)
    {
        $cart = Cart::findOrFail($id);
        $product = $cart->product;

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        if ($request->quantity > $product->stock) {
            return back()->with('error', 'Requested quantity not available.');
        }

        $cart->quantity = $request->quantity;
        $cart->save();

        return back()->with('success', 'Cart updated.');
    }

    // Remove Item
    public function remove($id)
    {
        Cart::findOrFail($id)->delete();
        return back()->with('success', 'Item removed.');
    }
}

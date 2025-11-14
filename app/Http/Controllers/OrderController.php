<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    // Place Order
    public function place()
    {
        $user = Auth::id();
        $cart = Cart::with('product')->where('user_id', $user)->get();

        if ($cart->isEmpty()) {
            return back()->with('error', 'Cart is empty.');
        }

        DB::beginTransaction();

        try {
            $total = 0;
            foreach ($cart as $item) {
                if ($item->quantity > $item->product->stock) {
                    return back()->with('error', 'Not enough stock.');
                }
                $total += ($item->quantity * $item->product->price);
            }

            $order = Order::create([
                'user_id' => $user,
                'total_price' => $total
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                // Reduce stock
                $item->product->decrement('stock', $item->quantity);
            }

            Cart::where('user_id', $user)->delete();

            // ✔ Load all order relationships for email
            $order->load(['user', 'items.product']);

            // ✔ Send Email
            Mail::to(auth()->user()->email)
                ->send(new OrderConfirmationMail($order));

            DB::commit();

            return redirect()->route('orders.history')
                             ->with('success', 'Order placed successfully! Email sent.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // Order history
    public function history()
    {
        $orders = Order::with('items.product')
                       ->where('user_id', Auth::id())
                       ->get();

        return view('orders.history', compact('orders'));
    }
}

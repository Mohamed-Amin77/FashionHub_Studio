<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); //Auth needed
    }

    public function show()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }
        $total = collect($cart)->sum(fn($l) => $l['unit_price'] * $l['quantity']);
        return view('checkout.show', compact('cart','total'));
    }

    public function place(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $order = Order::create([
            'user_id'     => auth()->id(),
            'status'      => 'pending',
            'total_price' => 0,
        ]);

        $attach = [];
        foreach ($cart as $line) {
            $lineTotal = $line['unit_price'] * $line['quantity'];
            $attach[$line['product_id']] = [
                'size'       => $line['size'],
                'color'      => $line['color'],
                'quantity'   => $line['quantity'],
                'unit_price' => $line['unit_price'],
                'line_total' => $lineTotal,
            ];
        }

        $order->products()->attach($attach);
        $order->recalcTotal();

        session()->forget('cart');

        return redirect()->route('orders.index')->with('success', 'Bestelling geplaatst!');
    }
}

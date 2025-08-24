<?php
// app/Http/Controllers/OrderController.php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * List the authenticated user's orders.
     */
    public function index()
    {
        $orders = Auth::user()
            ->orders()
            ->with(['products' => function ($q) {
                $q->withPivot(['size', 'color', 'quantity', 'unit_price', 'line_total']);
            }])
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    /**
     * (Deprecated) Direct order creation.
     * Keep as a guard to funnel users into the cart.
     */
    public function store()
    {
        return redirect()
            ->route('cart.index')
            ->with('success', 'Gebruik de winkelwagen om te bestellen.');
    }

    /**
     * Delete an order the user owns.
     */
    public function destroy(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order->delete();

        return back()->with('success', 'Bestelling verwijderd.');
    }
}

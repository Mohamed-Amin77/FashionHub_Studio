<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn($l) => $l['unit_price'] * $l['quantity']);
        return view('cart.index', compact('cart','total'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required','exists:products,id'],
            'quantity'   => ['nullable','integer','min:1'],
            'size'       => ['nullable','string','max:50'],
            'color'      => ['nullable','string','max:50'],
        ]);

        $product  = Product::findOrFail($data['product_id']);
        $quantity = $data['quantity'] ?? 1;

        $cart = session('cart', []);
        $key = $product->id.'|'.($data['size'] ?? '').'|'.($data['color'] ?? '');
        if (!isset($cart[$key])) {
            $cart[$key] = [
                'product_id' => $product->id,
                'name'       => $product->name,
                'size'       => $data['size']  ?? null,
                'color'      => $data['color'] ?? null,
                'quantity'   => 0,
                'unit_price' => (float)$product->price,
            ];
        }
        $cart[$key]['quantity'] += $quantity;

        session(['cart' => $cart]);
        return back()->with('success', 'Toegevoegd aan winkelwagen.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'key'      => ['required','string'],
            'quantity' => ['required','integer','min:0'],
        ]);

        $cart = session('cart', []);
        if (isset($cart[$data['key']])) {
            if ($data['quantity'] === 0) {
                unset($cart[$data['key']]);
            } else {
                $cart[$data['key']]['quantity'] = $data['quantity'];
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
}

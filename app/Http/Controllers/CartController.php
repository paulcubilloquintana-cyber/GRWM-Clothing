<?php
namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class CartController extends Controller
{
    public function add($id)
    {
        $products = [
            1 => ['name' => 'Oversized Shirt', 'price' => 450],
            2 => ['name' => 'Classic Hoodie', 'price' => 850],
            3 => ['name' => 'Cargo Pants', 'price' => 750],
        ];

        if (!isset($products[$id])) {
            abort(404);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = $products[$id];
            $cart[$id]['quantity'] = 1;
        }

        session()->put('cart', $cart);

        return redirect('/cart');
    }

    public function index()
    {
        return view('cart', [
            'cart' => session()->get('cart', [])
        ]);
    }
}
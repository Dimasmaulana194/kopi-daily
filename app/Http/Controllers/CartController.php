<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getCart();
        $cartItems = $cart->items;
        $total = $cartItems->sum(function($item) {
            return $item->menu->price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function count()
    {
        $cart = $this->getCart();
        $count = $cart->items()->sum('quantity');

        return response()->json(['count' => (int) $count]);
    }

    public function add(Request $request, Menu $menu)
    {
        $cart = $this->getCart();

        $cartItem = $cart->items()->where('menu_id', $menu->id)->first();
        $quantity = max(1, intval($request->input('quantity', 1)));

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            $cart->items()->create([
                'menu_id' => $menu->id,
                'quantity' => $quantity
            ]);
        }

        return redirect()->back()->with('success', 'Menu ditambahkan ke keranjang');
    }

    
    public function update(Request $request, CartItem $cartItem)
    {
        $quantity = max(1, intval($request->input('quantity', 1)));
        $cartItem->update(['quantity' => $quantity]);
        return redirect()->back();
    }
    
    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();
        return redirect()->back();
    }
    
    private function getCart()
    {
        $sessionId = Session::getId();
        $cart = Cart::firstOrCreate(['session_id' => $sessionId]);
        return $cart;
    }
}
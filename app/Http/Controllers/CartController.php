<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Add a song to the cart.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'song_id' => 'required|exists:songs,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // Set user_id to a static number (e.g., 1)
        $cart = Cart::create([
            'user_id' => 1, // Static user_id
            'song_id' => $validatedData['song_id'],
            'quantity' => $validatedData['quantity'],
        ]);

        return redirect()->route('cart.index')->with('success', 'song added to cart.');
    }

    /**
     * Display the cart items.
     */
    public function index()
    {
        $carts = Cart::with('song')->where('user_id', 1)->get(); // Static user_id
        return view('carts.index', compact('carts'));
    }

    /**
     * Remove a song from the cart.
     */
    public function destroy($id)
    {
        $cart = Cart::where('id', $id)->where('user_id', 1)->firstOrFail(); // Static user_id
        $cart->delete();

        return redirect()->route('cart.index')->with('success', 'song removed from cart.');
    }
}
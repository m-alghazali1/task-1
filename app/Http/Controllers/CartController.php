<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index() {
        $cart = Cart::with('product')->where('user_id', auth()->id())->get();
        return response()->json($cart);
    }

    public function store(Request $request, $product_id) {
        $validated = $request->validate(['quantity' => 'required|integer|min:1']);
        $product = Product::find($product_id);
        if (!$product) return response()->json(['message'=>'Product not found'], 404);

        $Cart = Cart::updateOrCreate(
            ['user_id'=>auth()->id(),'product_id'=>$product_id],
            ['quantity'=>$validated['quantity']]
        );

        return response()->json(['message'=>'Product added to cart', 'cart'=>$Cart]);
    }

    public function update(Request $request, $cart_id) {
        $validated = $request->validate(['quantity'=>'required|integer|min:1']);
        $Cart = Cart::where('id',$cart_id)->where('user_id',auth()->id())->firstOrFail();
        $Cart->update(['quantity'=>$validated['quantity']]);
        return response()->json(['message'=>'Cart updated']);
    }

    public function destroy($cart_id) {
        $Cart = Cart::where('id',$cart_id)->where('user_id',auth()->id())->firstOrFail();
        $Cart->delete();
        return response()->json(['message'=>'Product removed']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('cart.index', compact('cart', 'total'));
    }
    
    public function add(Request $request, Service $service)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$service->id])) {
            $cart[$service->id]['quantity']++;
        } else {
            $cart[$service->id] = [
                'id' => $service->id,
                'title' => $service->title,
                'price' => $service->price,
                'seller_id' => $service->seller_id,
                'seller_name' => $service->seller->name,
                'delivery_days' => $service->delivery_days,
                'quantity' => 1,
            ];
        }
        
        session()->put('cart', $cart);
        
        return redirect()->back()->with('success', 'Service added to cart!');
    }
    
    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        
        return redirect()->back()->with('success', 'Service removed from cart!');
    }
    
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }
        
        return redirect()->back();
    }
    
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared!');
    }
}
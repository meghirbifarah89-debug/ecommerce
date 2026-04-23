<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('orders.checkout', compact('cart', 'total'));
    }
    
    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
        
        // Create orders for each service in cart
        foreach ($cart as $item) {
            Order::create([
                'buyer_id' => auth()->id(),
                'service_id' => $item['id'],
                'total_price' => $item['price'] * $item['quantity'],
                'status' => 'pending',
            ]);
        }
        
        // Clear the cart
        session()->forget('cart');
        
        return redirect()->route('dashboard')->with('success', 'Order placed successfully!');
    }
    
   public function index()
{
    if (auth()->user()->isAdmin()) {
        // Admin can see all orders
        $orders = Order::with(['service', 'buyer'])->latest()->get();
    } else {
        // Buyers see only their orders
        $orders = Order::with(['service', 'buyer'])->where('buyer_id', auth()->id())->latest()->get();
    }
    
    return view('orders.index', compact('orders'));
}
    
   public function sellerOrders()
{
    if (auth()->user()->isAdmin()) {
        // Admin can see all orders
        $orders = Order::with(['service', 'buyer'])->latest()->get();
    } else {
        // Sellers see only orders for their services
        $orders = Order::with(['service', 'buyer'])
            ->whereHas('service', function ($query) {
                $query->where('seller_id', auth()->id());
            })
            ->latest()
            ->get();
    }
    
    return view('orders.seller', compact('orders'));
}
    
    public function updateStatus(Order $order, $status)
    {
        // Only seller can update status
        if ($order->service->seller_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'Unauthorized!');
        }
        
        $order->update(['status' => $status]);
        
        return redirect()->back()->with('success', 'Order status updated!');
    }
}
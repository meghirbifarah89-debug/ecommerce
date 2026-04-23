@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">Checkout</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Order Summary -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Order Summary</h2>
                
                @foreach($cart as $item)
                    <div class="border-b py-4 flex justify-between">
                        <div>
                            <p class="font-semibold">{{ $item['title'] }}</p>
                            <p class="text-sm text-gray-500">By {{ $item['seller_name'] }}</p>
                            <p class="text-sm text-gray-500">Delivery: {{ $item['delivery_days'] }} days</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold">{{ number_format($item['price']) }} TND</p>
                            <p class="text-sm text-gray-500">Qty: {{ $item['quantity'] }}</p>
                            <p class="text-sm font-semibold">Total: {{ number_format($item['price'] * $item['quantity']) }} TND</p>
                        </div>
                    </div>
                @endforeach
                
                <div class="pt-4 mt-4 border-t-2">
                    <div class="flex justify-between text-xl font-bold">
                        <span>Grand Total (TND):</span>
                        <span class="text-blue-600">{{ number_format($total) }} TND</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Payment Form -->
        <div>
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold mb-4">Payment Details</h2>
                
                <form method="POST" action="{{ route('orders.store') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Full Name</label>
                        <input type="text" value="{{ auth()->user()->name }}" class="w-full px-4 py-2 border rounded-lg bg-gray-100" readonly>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Email</label>
                        <input type="email" value="{{ auth()->user()->email }}" class="w-full px-4 py-2 border rounded-lg bg-gray-100" readonly>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Payment Method</label>
                        <select class="w-full px-4 py-2 border rounded-lg">
                            <option>Credit Card (Demo)</option>
                            <option>PayPal (Demo)</option>
                            <option>Bank Transfer (Demo)</option>
                        </select>
                    </div>
                    
                    <div class="border-t pt-4 mt-4">
                        <div class="bg-blue-50 p-4 rounded-lg mb-4">
                            <p class="text-sm text-gray-600">💡 Demo Mode: No actual payment will be processed.</p>
                            <p class="text-sm text-gray-600">Your order will be created for testing purposes.</p>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition font-semibold">
                        Place Order
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
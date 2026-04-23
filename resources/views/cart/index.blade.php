@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">Shopping Cart</h1>
    
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif
    
    @if(count($cart) > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left">Service</th>
                        <th class="px-6 py-3 text-left">Seller</th>
                        <th class="px-6 py-3 text-center">Price (TND)</th>
                        <th class="px-6 py-3 text-center">Quantity</th>
                        <th class="px-6 py-3 text-center">Subtotal (TND)</th>
                        <th class="px-6 py-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                        <tr class="border-b">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-semibold">{{ $item['title'] }}</p>
                                    <p class="text-sm text-gray-500">{{ $item['delivery_days'] }} days delivery</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">{{ $item['seller_name'] }}</td>
                            <td class="px-6 py-4 text-center">{{ number_format($item['price']) }} TND</td>
                            <td class="px-6 py-4 text-center">
                                <form method="POST" action="{{ route('cart.update', $id) }}" class="inline">
                                    @csrf
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="w-20 px-2 py-1 border rounded text-center">
                                    <button type="submit" class="text-blue-600 ml-2">Update</button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-center font-semibold">{{ number_format($item['price'] * $item['quantity']) }} TND</td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('cart.remove', $id) }}" class="text-red-600 hover:text-red-800">Remove</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-100">
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-right font-bold">Total (TND):</td>
                        <td class="px-6 py-4 text-center font-bold text-xl text-blue-600">{{ number_format($total) }} TND</td>
                        <td class="px-6 py-4"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="flex justify-between mt-6">
            <a href="/" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">Continue Shopping</a>
            <div>
                <a href="{{ route('cart.clear') }}" class="bg-red-600 text-white px-6 py-2 rounded hover:bg-red-700 mr-4">Clear Cart</a>
                <a href="{{ route('checkout') }}" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Proceed to Checkout</a>
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-500 text-lg">Your cart is empty</p>
            <a href="/" class="inline-block mt-4 bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Browse Services</a>
        </div>
    @endif
</div>
@endsection
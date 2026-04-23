@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">My Orders</h1>
    
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif
    
    @if(count($orders) > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left">Order ID</th>
                        <th class="px-6 py-3 text-left">Service</th>
                        <th class="px-6 py-3 text-left">Seller</th>
                        <th class="px-6 py-3 text-center">Total (TND)</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        <th class="px-6 py-3 text-center">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr class="border-b">
                            <td class="px-6 py-4">#{{ $order->id }}</td>
                            <td class="px-6 py-4">{{ $order->service->title }}</td>
                            <td class="px-6 py-4">{{ $order->service->seller->name }}</td>
                            <td class="px-6 py-4 text-center">{{ number_format($order->total_price) }} TND</td>
                            <td class="px-6 py-4 text-center">
                                @if($order->status == 'pending')
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-sm">Pending</span>
                                @elseif($order->status == 'confirmed')
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm">Confirmed</span>
                                @elseif($order->status == 'completed')
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm">Completed</span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm">Cancelled</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">{{ $order->created_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-500">You haven't placed any orders yet.</p>
            <a href="/" class="inline-block mt-4 bg-blue-600 text-white px-6 py-2 rounded">Browse Services</a>
        </div>
    @endif
</div>
@endsection
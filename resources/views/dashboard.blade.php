@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <!-- Email Verification Banner with Direct Link -->
    @if(!auth()->user()->hasVerifiedEmail())
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-6 flex items-center justify-between flex-wrap gap-2">
            <div>
                <svg class="inline w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                ⚠️ Please verify your email address to access all features.
            </div>
            <a href="{{ route('verification.verify-direct') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-semibold">
                Verify Email Instantly
            </a>
        </div>
    @endif

    <h1 class="text-3xl font-bold mb-2">Welcome, {{ Auth::user()->name }}!</h1>
    <p class="text-gray-600 mb-8">Role: {{ ucfirst(Auth::user()->role) }}</p>
    
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif
    
    @if(Auth::user()->isSeller())
        <!-- Seller Dashboard -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">Seller Dashboard</h2>
                <a href="{{ route('services.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                    + Post New Service
                </a>
            </div>
            
            <h3 class="font-semibold mb-3 text-lg">Your Services ({{ Auth::user()->services->count() }})</h3>
            
            @if(Auth::user()->services->count() > 0)
                <div class="space-y-4">
                    @foreach(Auth::user()->services as $service)
                        <div class="border rounded-lg p-4 hover:shadow transition">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h4 class="font-bold text-lg">{{ $service->title }}</h4>
                                    <p class="text-gray-600 text-sm mt-1">{{ Str::limit($service->description, 100) }}</p>
                                    <div class="flex gap-4 mt-2">
                                        <span class="text-blue-600 font-bold">{{ number_format($service->price) }} TND</span>
                                        <span class="text-gray-500">{{ $service->delivery_days }} days delivery</span>
                                        <span class="text-gray-500">{{ $service->category->name }}</span>
                                    </div>
                                </div>
                                <div class="flex gap-3">
                                    <a href="{{ route('services.show', $service) }}" class="text-blue-600 hover:text-blue-800">View</a>
                                    <a href="{{ route('services.edit', $service) }}" class="text-green-600 hover:text-green-800">Edit</a>
                                    <form method="POST" action="{{ route('services.destroy', $service) }}" onsubmit="return confirm('Delete this service?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500">You haven't posted any services yet.</p>
            @endif
        </div>
        
        <!-- Seller Reviews Summary -->
        @php
            $sellerReviews = \App\Models\Review::where('seller_id', Auth::id())->get();
            $avgRating = $sellerReviews->avg('rating') ?? 0;
        @endphp
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold">Your Ratings</h2>
                <a href="{{ route('reviews.index') }}" class="text-blue-600 hover:underline">View all reviews →</a>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-center">
                    <div class="text-4xl font-bold text-blue-600">{{ number_format($avgRating, 1) }}</div>
                    <div class="flex text-yellow-500 text-lg">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($avgRating)) ★ @else ☆ @endif
                        @endfor
                    </div>
                    <p class="text-sm text-gray-500">{{ $sellerReviews->count() }} reviews</p>
                </div>
                <div class="flex-1">
                    @for($i = 5; $i >= 1; $i--)
                        @php
                            $count = $sellerReviews->where('rating', $i)->count();
                            $percentage = $sellerReviews->count() > 0 ? ($count / $sellerReviews->count()) * 100 : 0;
                        @endphp
                        <div class="flex items-center gap-2 text-sm">
                            <span class="w-8">{{ $i }} ★</span>
                            <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-yellow-500 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                            <span class="w-8 text-gray-500">{{ $count }}</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
        
    @elseif(Auth::user()->isAdmin())
        <!-- Admin Dashboard -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">Admin Dashboard</h2>
            <p>Manage users, services, and categories here.</p>
            <div class="grid grid-cols-3 gap-4 mt-6">
                <div class="bg-blue-100 p-4 rounded">
                    <h3 class="font-bold">Total Users</h3>
                    <p class="text-2xl">{{ \App\Models\User::count() }}</p>
                </div>
                <div class="bg-green-100 p-4 rounded">
                    <h3 class="font-bold">Total Services</h3>
                    <p class="text-2xl">{{ \App\Models\Service::count() }}</p>
                </div>
                <div class="bg-purple-100 p-4 rounded">
                    <h3 class="font-bold">Total Orders</h3>
                    <p class="text-2xl">{{ \App\Models\Order::count() }}</p>
                </div>
            </div>
            <div class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Go to Admin Panel →</a>
            </div>
        </div>
        
    @else
        <!-- Buyer Dashboard -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">Your Orders</h2>
            @if(Auth::user()->orders->count() > 0)
                <div class="space-y-3">
                    @foreach(Auth::user()->orders as $order)
                        <div class="border p-3 rounded flex justify-between items-center">
                            <div>
                                <p class="font-semibold">{{ $order->service->title }}</p>
                                <p class="text-sm text-gray-500">Seller: {{ $order->service->seller->name }} - {{ number_format($order->total_price) }} TND</p>
                                <p class="text-xs text-gray-400">{{ $order->created_at->diffForHumans() }}</p>
                            </div>
                            <div>
                                @if($order->status == 'pending')
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">Pending</span>
                                @elseif($order->status == 'confirmed')
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">Confirmed</span>
                                @elseif($order->status == 'completed')
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Completed</span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">Cancelled</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                    <div class="mt-4">
                        <a href="{{ route('orders.index') }}" class="text-blue-600 hover:underline">View all orders →</a>
                    </div>
                </div>
            @else
                <p class="text-gray-500">You haven't placed any orders yet.</p>
                <a href="/" class="inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded">Browse Services</a>
            @endif
        </div>
    @endif
    
    <!-- Quick Profile Info Card -->
    <div class="mt-8 bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="font-bold text-lg">Account Information</h3>
                <p class="text-gray-600">Email: {{ Auth::user()->email }}</p>
                <p class="text-gray-600">Verified: 
                    @if(Auth::user()->hasVerifiedEmail())
                        <span class="text-green-600">✓ Yes</span>
                    @else
                        <span class="text-red-600">✗ No</span>
                    @endif
                </p>
                <p class="text-gray-600">Member since: {{ Auth::user()->created_at->format('M d, Y') }}</p>
            </div>
            <a href="{{ route('profile.edit') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                Manage Account
            </a>
        </div>
    </div>
</div>
@endsection
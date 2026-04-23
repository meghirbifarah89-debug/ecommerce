@extends('layouts.app')

@section('title', $service->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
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

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="md:flex">
            <!-- Service Image -->
            <div class="md:w-1/3 bg-gray-200 flex items-center justify-center min-h-[300px]">
                @if($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="w-full h-full object-cover">
                @else
                    <div class="text-center p-8">
                        <svg class="w-32 h-32 text-gray-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-gray-500 mt-2">No Image</p>
                    </div>
                @endif
            </div>
            
            <!-- Service Info -->
            <div class="md:w-2/3 p-8">
                <div class="mb-4">
                    <span class="text-sm text-blue-600 bg-blue-100 px-3 py-1 rounded-full">{{ $service->category->name }}</span>
                </div>
                <h1 class="text-3xl font-bold mb-4">{{ $service->title }}</h1>
                
                <!-- Average Rating -->
                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-500">
                        @php
                            $avgRating = $service->reviews->avg('rating') ?? 0;
                        @endphp
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($avgRating))
                                ★
                            @else
                                ☆
                            @endif
                        @endfor
                    </div>
                    <span class="text-gray-500 ml-2">({{ $service->reviews->count() }} reviews)</span>
                </div>

                <div class="flex items-center mb-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr($service->seller->name, 0, 1) }}
                        </div>
                        <div class="ml-3">
                            <p class="font-semibold">{{ $service->seller->name }}</p>
                            <p class="text-sm text-gray-500">Freelancer</p>
                        </div>
                    </div>
                </div>
                
                <p class="text-gray-600 mb-6 leading-relaxed">{{ $service->description }}</p>
                
                <div class="border-t pt-6 mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <span class="text-gray-500">Delivery Time</span>
                            <p class="text-xl font-semibold">{{ $service->delivery_days }} days</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Price</span>
                            <p class="text-3xl font-bold text-blue-600">{{ number_format($service->price) }} TND</p>
                        </div>
                    </div>
                </div>
                
                @auth
                    @if(Auth::user()->isBuyer())
                        @php
                            $hasOrder = \App\Models\Order::where('buyer_id', auth()->id())
                                ->where('service_id', $service->id)
                                ->where('status', '!=', 'cancelled')
                                ->exists();
                            $inWishlist = \App\Models\Wishlist::where('user_id', auth()->id())
                                ->where('service_id', $service->id)
                                ->exists();
                        @endphp
                        
                        @if($hasOrder)
                            <div class="bg-green-50 border border-green-200 rounded-lg p-3 mb-4 text-center">
                                <p class="text-green-700 text-sm">✓ You have purchased this service</p>
                            </div>
                        @endif
                        
                        <div class="flex gap-3">
                            <form method="POST" action="{{ route('cart.add', $service) }}" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                                    Add to Cart - {{ number_format($service->price) }} TND
                                </button>
                            </form>
                            
                            <form method="POST" action="{{ route('wishlist.add', $service) }}">
                                @csrf
                                <button type="submit" class="bg-gray-200 text-gray-700 p-3 rounded-lg hover:bg-yellow-100 hover:text-yellow-600 transition">
                                    @if($inWishlist)
                                        <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                        </svg>
                                    @else
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                        </svg>
                                    @endif
                                </button>
                            </form>
                        </div>
                    @elseif(Auth::user()->id === $service->seller_id)
                        <div class="bg-gray-100 p-4 rounded-lg text-center">
                            <p class="text-gray-600">This is your service. You cannot order your own service.</p>
                            <div class="mt-3 flex gap-3 justify-center">
                                <a href="{{ route('services.edit', $service) }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm">
                                    Edit Service
                                </a>
                            </div>
                        </div>
                    @endif
                @else
                    <a href="/login" class="block w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition text-center font-semibold">
                        Login to Order
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Write a Review Section -->
    @auth
        @if(Auth::user()->isBuyer())
            @php
                $hasOrdered = \App\Models\Order::where('buyer_id', auth()->id())
                    ->where('service_id', $service->id)
                    ->where('status', '!=', 'cancelled')
                    ->exists();
                $hasReviewed = $service->reviews->where('buyer_id', auth()->id())->count() > 0;
            @endphp
            
            @if($hasOrdered && !$hasReviewed)
                <div class="mt-8 bg-white rounded-lg shadow p-6">
                    <h3 class="text-xl font-bold mb-4">Write a Review</h3>
                    <form method="POST" action="{{ route('reviews.store') }}">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">
                        <input type="hidden" name="seller_id" value="{{ $service->seller_id }}">
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">Rating</label>
                            <div class="flex flex-wrap gap-4">
                                <label class="flex items-center gap-1">
                                    <input type="radio" name="rating" value="5" required> ★★★★★ (5/5)
                                </label>
                                <label class="flex items-center gap-1">
                                    <input type="radio" name="rating" value="4"> ★★★★☆ (4/5)
                                </label>
                                <label class="flex items-center gap-1">
                                    <input type="radio" name="rating" value="3"> ★★★☆☆ (3/5)
                                </label>
                                <label class="flex items-center gap-1">
                                    <input type="radio" name="rating" value="2"> ★★☆☆☆ (2/5)
                                </label>
                                <label class="flex items-center gap-1">
                                    <input type="radio" name="rating" value="1"> ★☆☆☆☆ (1/5)
                                </label>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 mb-2">Your Review</label>
                            <textarea name="comment" rows="3" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" placeholder="Share your experience with this service..."></textarea>
                        </div>
                        
                        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                            Submit Review
                        </button>
                    </form>
                </div>
            @endif
        @endif
    @endauth

    <!-- Display Reviews with Edit/Delete Buttons -->
    <div class="mt-8 bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold mb-4">Customer Reviews ({{ $service->reviews->count() }})</h3>
        
        @if($service->reviews->count() > 0)
            <div class="space-y-4">
                @foreach($service->reviews as $review)
                    <div class="border-b pb-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold">{{ $review->buyer->name }}</span>
                                    <div class="text-yellow-500 text-sm">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating) ★ @else ☆ @endif
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-gray-600 mt-2">{{ $review->comment }}</p>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-gray-400">{{ $review->created_at->diffForHumans() }}</div>
                                @if(auth()->check() && (auth()->id() === $review->buyer_id || auth()->user()->isAdmin()))
                                    <div class="flex gap-2 mt-2 justify-end">
                                        <a href="{{ route('reviews.edit', $review) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                                        <form method="POST" action="{{ route('reviews.destroy', $review) }}" onsubmit="return confirm('Are you sure you want to delete this review?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">No reviews yet. Be the first to review!</p>
        @endif
    </div>
    
    <!-- Back Button -->
    <div class="mt-6">
        <a href="/" class="text-blue-600 hover:underline">← Back to all services</a>
    </div>
</div>
@endsection
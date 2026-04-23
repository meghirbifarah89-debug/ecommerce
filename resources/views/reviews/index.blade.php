@extends('layouts.app')

@section('title', 'My Reviews')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-2">My Reviews</h1>
    <p class="text-gray-600 mb-8">Reviews from your customers</p>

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

    @php
        $avgRating = $reviews->avg('rating') ?? 0;
        $totalReviews = $reviews->count();
    @endphp

    <!-- Rating Summary -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="text-center">
                <div class="text-6xl font-bold text-blue-600">{{ number_format($avgRating, 1) }}</div>
                <div class="flex justify-center text-yellow-500 text-2xl mt-2">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= round($avgRating)) ★ @else ☆ @endif
                    @endfor
                </div>
                <p class="text-gray-500 mt-2">Based on {{ $totalReviews }} reviews</p>
            </div>
            <div>
                @for($i = 5; $i >= 1; $i--)
                    @php
                        $count = $reviews->where('rating', $i)->count();
                        $percentage = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                    @endphp
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-sm w-8">{{ $i }} ★</span>
                        <div class="flex-1 h-3 bg-gray-200 rounded-full overflow-hidden">
                            <div class="h-full bg-yellow-500 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                        <span class="text-sm text-gray-500 w-12">{{ $count }}</span>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Reviews List -->
    @if($totalReviews > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @foreach($reviews as $review)
                <div class="border-b p-6 hover:bg-gray-50">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ substr($review->buyer->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold">{{ $review->buyer->name }}</p>
                                    <div class="text-yellow-500 text-sm">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating) ★ @else ☆ @endif
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <p class="text-gray-700 mt-2">{{ $review->comment }}</p>
                            <p class="text-sm text-gray-400 mt-2">Service: {{ $review->service->title }}</p>
                        </div>
                        <div class="text-right">
                            <div class="text-sm text-gray-400 mb-2">{{ $review->created_at->diffForHumans() }}</div>
                            <!-- Edit and Delete buttons for review owner or admin -->
                            @if(auth()->check() && (auth()->id() === $review->buyer_id || auth()->user()->isAdmin()))
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('reviews.edit', $review) }}" class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('reviews.destroy', $review) }}" onsubmit="return confirm('Are you sure you want to delete this review?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-500">No reviews yet.</p>
            <p class="text-sm text-gray-400 mt-2">Complete orders to receive reviews from buyers!</p>
        </div>
    @endif
</div>
@endsection
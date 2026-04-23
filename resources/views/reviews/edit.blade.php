@extends('layouts.app')

@section('title', 'Edit Review')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white rounded-lg shadow p-8">
        <h1 class="text-2xl font-bold mb-6">Edit Your Review</h1>
        
        <form method="POST" action="{{ route('reviews.update', $review) }}">
            @csrf
            @method('PUT')
            
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-3">Rating</label>
                <div class="flex flex-wrap gap-4">
                    <label class="flex items-center gap-1">
                        <input type="radio" name="rating" value="5" {{ $review->rating == 5 ? 'checked' : '' }}> ★★★★★ (5/5)
                    </label>
                    <label class="flex items-center gap-1">
                        <input type="radio" name="rating" value="4" {{ $review->rating == 4 ? 'checked' : '' }}> ★★★★☆ (4/5)
                    </label>
                    <label class="flex items-center gap-1">
                        <input type="radio" name="rating" value="3" {{ $review->rating == 3 ? 'checked' : '' }}> ★★★☆☆ (3/5)
                    </label>
                    <label class="flex items-center gap-1">
                        <input type="radio" name="rating" value="2" {{ $review->rating == 2 ? 'checked' : '' }}> ★★☆☆☆ (2/5)
                    </label>
                    <label class="flex items-center gap-1">
                        <input type="radio" name="rating" value="1" {{ $review->rating == 1 ? 'checked' : '' }}> ★☆☆☆☆ (1/5)
                    </label>
                </div>
                @error('rating')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Your Review</label>
                <textarea name="comment" rows="5" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600">{{ old('comment', $review->comment) }}</textarea>
                @error('comment')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Update Review
                </button>
                <a href="{{ route('services.show', $review->service_id) }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
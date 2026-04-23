<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Service;
use App\Models\Order;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
   public function index()
{
    if (auth()->user()->isAdmin()) {
        // Admin can see all reviews
        $reviews = Review::with(['service', 'buyer', 'seller'])->latest()->get();
    } else {
        // Sellers see only reviews for their services
        $reviews = Review::with(['service', 'buyer', 'seller'])
                        ->where('seller_id', auth()->id())
                        ->latest()
                        ->get();
    }
    
    return view('reviews.index', compact('reviews'));
}

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'seller_id' => 'required|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Check if user already reviewed this service
        $existingReview = Review::where('buyer_id', auth()->id())
            ->where('service_id', $request->service_id)
            ->first();

        if ($existingReview) {
            return redirect()->back()->with('error', 'You have already reviewed this service!');
        }

        // Check if user actually purchased this service
        $hasOrder = Order::where('buyer_id', auth()->id())
            ->where('service_id', $request->service_id)
            ->exists();

        if (!$hasOrder) {
            return redirect()->back()->with('error', 'You can only review services you have purchased!');
        }

        Review::create([
            'service_id' => $request->service_id,
            'buyer_id' => auth()->id(),
            'seller_id' => $request->seller_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Thank you for your review!');
    }

    public function edit(Review $review)
    {
        // Only the review owner can edit
        if (auth()->id() !== $review->buyer_id && !auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'You cannot edit this review!');
        }
        
        return view('reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        // Only the review owner can update
        if (auth()->id() !== $review->buyer_id && !auth()->user()->isAdmin()) {
            return redirect()->back()->with('error', 'You cannot update this review!');
        }
        
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Review updated successfully!');
    }

    public function destroy(Review $review)
    {
        // Only admin or review owner can delete
        if (auth()->user()->isAdmin() || auth()->id() === $review->buyer_id) {
            $review->delete();
            return redirect()->back()->with('success', 'Review deleted successfully!');
        }
        
        return redirect()->back()->with('error', 'Unauthorized to delete this review!');
    }
}
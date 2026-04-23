<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Service;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
   public function index()
{
    if (auth()->user()->isAdmin()) {
        // Admin can see all wishlists
        $wishlists = Wishlist::with('service')->get();
    } else {
        // Users see only their wishlist
        $wishlists = Wishlist::with('service')->where('user_id', auth()->id())->get();
    }
    
    return view('wishlist.index', compact('wishlists'));
}

    public function add(Service $service)
    {
        $exists = Wishlist::where('user_id', auth()->id())
            ->where('service_id', $service->id)
            ->exists();

        if (!$exists) {
            Wishlist::create([
                'user_id' => auth()->id(),
                'service_id' => $service->id,
            ]);
            return redirect()->back()->with('success', 'Added to wishlist!');
        }

        return redirect()->back()->with('error', 'Already in wishlist!');
    }

    public function remove(Wishlist $wishlist)
    {
        if ($wishlist->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized!');
        }
        
        $wishlist->delete();
        return redirect()->back()->with('success', 'Removed from wishlist!');
    }
}
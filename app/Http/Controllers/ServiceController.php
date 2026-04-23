<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::with(['seller', 'category'])->where('status', 'active');
        
        // Search by keyword
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        // Sort by price or date
        if ($request->has('sort')) {
            switch($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }
        
        $services = $query->paginate(6);
        $categories = Category::all();
        $selectedCategory = $request->category;
        $searchTerm = $request->search;
        $sortBy = $request->sort;
        
        return view('home', compact('services', 'categories', 'selectedCategory', 'searchTerm', 'sortBy'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:5',
            'description' => 'required|min:20',
            'price' => 'required|numeric|min:5',
            'delivery_days' => 'required|integer|min:1',
            'category_id' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('services', 'public');
        }

        Service::create([
            'seller_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'delivery_days' => $request->delivery_days,
            'category_id' => $request->category_id,
            'image' => $imagePath,
            'status' => 'active',
        ]);

        return redirect()->route('dashboard')->with('success', 'Service created successfully!');
    }

    public function show(Service $service)
    {
        return view('services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        $categories = Category::all();
        return view('services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'title' => 'required|min:5',
            'description' => 'required|min:20',
            'price' => 'required|numeric|min:1',
            'delivery_days' => 'required|integer|min:1',
            'category_id' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $imagePath = $request->file('image')->store('services', 'public');
            $service->image = $imagePath;
        }

        $service->update([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'delivery_days' => $request->delivery_days,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('dashboard')->with('success', 'Service updated successfully!');
    }

    public function destroy(Service $service)
    {
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        $service->delete();
        
        return redirect()->route('dashboard')->with('success', 'Service deleted successfully!');
    }

    // AJAX Search Method
    public function ajaxSearch(Request $request)
    {
        try {
            $query = Service::with(['seller', 'category'])->where('status', 'active');
            
            if ($request->has('search') && $request->search != '') {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%');
                });
            }
            
            $services = $query->limit(6)->get();
            
            $html = view('partials.service-cards', compact('services'))->render();
            
            return response()->json([
                'success' => true,
                'html' => $html
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
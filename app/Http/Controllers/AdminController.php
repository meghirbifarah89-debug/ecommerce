<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Service;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalSellers = User::where('role', 'seller')->count();
        $totalBuyers = User::where('role', 'buyer')->count();
        $totalServices = Service::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        
        $recentOrders = Order::with(['service', 'buyer'])->latest()->take(5)->get();
        $recentServices = Service::with(['seller', 'category'])->latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'totalUsers', 'totalSellers', 'totalBuyers',
            'totalServices', 'totalOrders', 'pendingOrders', 'completedOrders',
            'recentOrders', 'recentServices'
        ));
    }
    
    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users', compact('users'));
    }
    
    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,seller,buyer'
        ]);
        
        $user->update(['role' => $request->role]);
        
        return redirect()->back()->with('success', 'User role updated successfully!');
    }
    
    public function deleteUser(User $user)
    {
        // Don't allow deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account!');
        }
        
        // Delete user's services first
        foreach ($user->services as $service) {
            if ($service->image) {
                \Storage::disk('public')->delete($service->image);
            }
            $service->delete();
        }
        
        $user->delete();
        return redirect()->back()->with('success', 'User deleted successfully!');
    }
    
    public function services()
    {
        $services = Service::with(['seller', 'category'])->latest()->paginate(10);
        return view('admin.services', compact('services'));
    }
    
    public function updateServiceStatus(Request $request, Service $service)
    {
        $request->validate([
            'status' => 'required|in:active,pending,inactive'
        ]);
        
        $service->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Service status updated successfully!');
    }
    
    public function deleteService(Service $service)
    {
        // Delete image if exists
        if ($service->image) {
            \Storage::disk('public')->delete($service->image);
        }
        $service->delete();
        return redirect()->back()->with('success', 'Service deleted successfully!');
    }
    
    public function orders()
    {
        $orders = Order::with(['service', 'buyer', 'service.seller'])->latest()->paginate(10);
        return view('admin.orders', compact('orders'));
    }
    
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled'
        ]);
        
        $order->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Order status updated successfully!');
    }
    
    public function categories()
    {
        $categories = Category::all();
        return view('admin.categories', compact('categories'));
    }
    
    public function createCategory()
    {
        return view('admin.create-category');
    }
    
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories|max:100',
            'slug' => 'required|unique:categories|max:100',
            'description' => 'nullable|max:500',
        ]);
        
        Category::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
        ]);
        
        return redirect()->route('admin.categories')->with('success', 'Category created successfully!');
    }
    
    public function editCategory(Category $category)
    {
        return view('admin.edit-category', compact('category'));
    }
    
    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|unique:categories,name,' . $category->id . '|max:100',
            'slug' => 'required|unique:categories,slug,' . $category->id . '|max:100',
            'description' => 'nullable|max:500',
        ]);
        
        $category->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
        ]);
        
        return redirect()->route('admin.categories')->with('success', 'Category updated successfully!');
    }
    
    public function deleteCategory(Category $category)
    {
        // Check if category has services
        if ($category->services()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete category with services. Reassign services first.');
        }
        
        $category->delete();
        return redirect()->back()->with('success', 'Category deleted successfully!');
    }
}
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-3xl font-bold mb-2">Admin Dashboard</h1>
    <p class="text-gray-600 mb-8">Manage your marketplace from here</p>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-500 text-sm">Total Users</h3>
            <p class="text-3xl font-bold">{{ \App\Models\User::count() }}</p>
            <a href="{{ route('admin.users') }}" class="text-blue-600 text-sm mt-2 inline-block hover:underline">Manage Users →</a>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-500 text-sm">Total Services</h3>
            <p class="text-3xl font-bold">{{ \App\Models\Service::count() }}</p>
            <a href="{{ route('admin.services') }}" class="text-blue-600 text-sm mt-2 inline-block hover:underline">Manage Services →</a>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-500 text-sm">Total Orders</h3>
            <p class="text-3xl font-bold">{{ \App\Models\Order::count() }}</p>
            <a href="{{ route('admin.orders') }}" class="text-blue-600 text-sm mt-2 inline-block hover:underline">Manage Orders →</a>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-500 text-sm">Categories</h3>
            <p class="text-3xl font-bold">{{ \App\Models\Category::count() }}</p>
            <a href="{{ route('admin.categories') }}" class="text-blue-600 text-sm mt-2 inline-block hover:underline">Manage Categories →</a>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
            <div class="space-y-3">
                <a href="{{ route('admin.categories.create') }}" class="block bg-blue-100 text-blue-700 px-4 py-2 rounded hover:bg-blue-200 text-center">
                    + Add New Category
                </a>
                <a href="{{ route('admin.users') }}" class="block bg-green-100 text-green-700 px-4 py-2 rounded hover:bg-green-200 text-center">
                    👥 Manage Users
                </a>
                <a href="{{ route('admin.services') }}" class="block bg-purple-100 text-purple-700 px-4 py-2 rounded hover:bg-purple-200 text-center">
                    📦 Manage Services
                </a>
                <a href="{{ route('admin.orders') }}" class="block bg-yellow-100 text-yellow-700 px-4 py-2 rounded hover:bg-yellow-200 text-center">
                    📋 Manage Orders
                </a>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">User Roles Guide</h2>
            <div class="space-y-2 text-sm">
                <p><span class="font-bold text-blue-600">Admin</span> - Full access to manage everything</p>
                <p><span class="font-bold text-green-600">Seller</span> - Can post and manage services</p>
                <p><span class="font-bold text-purple-600">Buyer</span> - Can purchase services</p>
            </div>
        </div>
    </div>
@endsection
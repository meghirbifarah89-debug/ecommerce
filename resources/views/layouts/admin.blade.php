<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - DevMarket</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Admin Navigation -->
    <nav class="bg-gray-900 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-8">
                    <a href="/" class="text-2xl font-bold text-blue-400">DevMarket Admin</a>
                    <div class="flex space-x-4">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-400 {{ request()->routeIs('admin.dashboard') ? 'text-blue-400' : '' }}">Dashboard</a>
                        <a href="{{ route('admin.users') }}" class="hover:text-blue-400 {{ request()->routeIs('admin.users') ? 'text-blue-400' : '' }}">Users</a>
                        <a href="{{ route('admin.services') }}" class="hover:text-blue-400 {{ request()->routeIs('admin.services') ? 'text-blue-400' : '' }}">Services</a>
                        <a href="{{ route('admin.orders') }}" class="hover:text-blue-400 {{ request()->routeIs('admin.orders') ? 'text-blue-400' : '' }}">Orders</a>
                        <a href="{{ route('admin.categories') }}" class="hover:text-blue-400 {{ request()->routeIs('admin.categories') ? 'text-blue-400' : '' }}">Categories</a>
                    </div>
                </div>
                <div class="flex space-x-4">
                    <a href="/" class="hover:text-blue-400">View Site</a>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-blue-400">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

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
        
        @yield('content')
    </div>
</body>
</html>
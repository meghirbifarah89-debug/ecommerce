<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DevMarket')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navigation - SAME ON EVERY PAGE -->
    <nav class="bg-white shadow-lg fixed top-0 left-0 right-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div>
                    <a href="/" class="text-2xl font-bold text-blue-600 hover:text-blue-700">DevMarket</a>
                </div>
                
                <!-- Navigation Links -->
                <div class="flex space-x-4 items-center">
                    <a href="/" class="text-gray-700 hover:text-blue-600 transition">Home</a>
                    <a href="/cart" class="text-gray-700 hover:text-blue-600 transition">Cart</a>
                    <a href="{{ route('wishlist.index') }}" class="text-gray-700 hover:text-blue-600 transition">Wishlist</a>
                    
                    @auth
                        <a href="/dashboard" class="text-gray-700 hover:text-blue-600 transition">Dashboard</a>
                        <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-blue-600 transition">Profile</a>
                        
                        @if(Auth::user()->isSeller())
                            <a href="{{ route('orders.seller') }}" class="text-gray-700 hover:text-blue-600 transition">Orders</a>
                            <a href="{{ route('reviews.index') }}" class="text-gray-700 hover:text-blue-600 transition">Reviews</a>
                        @else
                            <a href="{{ route('orders.index') }}" class="text-gray-700 hover:text-blue-600 transition">My Orders</a>
                        @endif
                        
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-blue-600 transition font-bold">Admin</a>
                        @endif
                        
                        <!-- Notification Bell -->
                        <div class="relative ml-2">
                            <a href="{{ route('notifications.index') }}" class="text-gray-700 hover:text-blue-600 transition relative block">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                                <span id="notification-badge" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5 min-w-[18px] text-center hidden">0</span>
                            </a>
                        </div>
                        
                        <form method="POST" action="/logout" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-blue-600 transition">Logout</button>
                        </form>
                    @else
                        <a href="/login" class="text-gray-700 hover:text-blue-600 transition">Login</a>
                        <a href="/register" class="text-gray-700 hover:text-blue-600 transition">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Add padding top to prevent content from hiding under fixed navbar -->
    <div class="pt-16">
        <main>
            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2025 DevMarket. All rights reserved.</p>
        </div>
    </footer>

    <!-- JavaScript for Notifications -->
    <script>
        function fetchUnreadCount() {
            @auth
                fetch('{{ route("notifications.unreadCount") }}')
                    .then(response => response.json())
                    .then(data => {
                        const badge = document.getElementById('notification-badge');
                        if (badge) {
                            if (data.count > 0) {
                                badge.textContent = data.count > 99 ? '99+' : data.count;
                                badge.classList.remove('hidden');
                            } else {
                                badge.classList.add('hidden');
                            }
                        }
                    })
                    .catch(error => console.error('Error fetching notifications:', error));
            @endauth
        }
        
        // Fetch on page load
        fetchUnreadCount();
        
        // Fetch every 30 seconds
        setInterval(fetchUnreadCount, 30000);
    </script>
</body>
</html>
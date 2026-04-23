@extends('layouts.app')

@section('title', 'DevMarket - Freelance Services Marketplace')

@section('content')
<!-- Email Verification Banner -->
@auth
    @if(!auth()->user()->hasVerifiedEmail())
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-6 text-center max-w-7xl mx-auto mt-4">
            <svg class="inline w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
            ⚠️ Please verify your email address to access all features. 
            <a href="{{ route('verification.notice') }}" class="underline font-bold hover:text-yellow-800">Click here to verify</a>
        </div>
    @endif
@endauth

<!-- Hero Section -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Find Expert Freelancers</h1>
        <p class="text-xl mb-8">Hire talented professionals for your next project</p>
        
        <!-- AJAX Search Form -->
        <div class="max-w-2xl mx-auto">
            <div class="flex">
                <input type="text" id="ajax-search" placeholder="Search services..." autocomplete="off" class="flex-1 px-4 py-3 rounded-l-lg text-gray-900 focus:outline-none">
                <button id="search-btn" class="bg-yellow-500 text-gray-900 px-6 py-3 rounded-r-lg hover:bg-yellow-600 font-semibold">
                    Search
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Categories (No Children/Subcategories - Simple Version) -->
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h2 class="text-xl font-bold mb-4">Browse by Category</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($categories->where('parent_id', null) as $category)
                <div class="bg-white rounded-lg shadow p-4 hover:shadow-md transition">
                    <h3 class="font-bold text-lg mb-2 text-blue-600">{{ $category->name }}</h3>
                    <p class="text-gray-500 text-sm mb-3">{{ $category->description ?? 'Browse ' . $category->name . ' services' }}</p>
                    <a href="?category={{ $category->id }}" class="block mt-2 text-blue-600 text-sm font-semibold hover:underline">
                        View All {{ $category->name }} →
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    
    <!-- Sort and Results Info -->
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
        <p class="text-gray-600">Found {{ $services->total() }} services</p>
        <div class="flex items-center gap-3">
            <label class="text-gray-600">Sort by:</label>
            <select onchange="window.location.href=this.value" class="px-3 py-1 border rounded focus:outline-none focus:border-blue-600">
                <option value="?{{ http_build_query(array_merge(request()->all(), ['sort' => 'newest'])) }}" {{ ($sortBy ?? 'newest') == 'newest' ? 'selected' : '' }}>Newest</option>
                <option value="?{{ http_build_query(array_merge(request()->all(), ['sort' => 'price_asc'])) }}" {{ $sortBy == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="?{{ http_build_query(array_merge(request()->all(), ['sort' => 'price_desc'])) }}" {{ $sortBy == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
            </select>
        </div>
    </div>
</div>

<!-- Services List -->
<div class="max-w-7xl mx-auto px-4 py-12">
    <!-- Loading indicator -->
    <div id="search-loading" class="hidden text-center py-12">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        <p class="text-gray-500 mt-2">Searching...</p>
    </div>
    
    <!-- AJAX Results Container -->
    <div id="search-results" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
    
    <!-- Original Services Grid -->
    <div id="services-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($services as $service)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                @if($service->image)
                    <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-300 flex items-center justify-center">
                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
                <div class="p-6">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-blue-600 bg-blue-100 px-2 py-1 rounded">{{ $service->category->name }}</span>
                        <div class="flex text-yellow-500 text-sm">
                            @php
                                $avgRating = $service->reviews->avg('rating') ?? 0;
                            @endphp
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($avgRating)) ★ @else ☆ @endif
                            @endfor
                            <span class="text-gray-400 ml-1">({{ $service->reviews->count() }})</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold mb-2">{{ $service->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($service->description, 80) }}</p>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-2xl font-bold text-blue-600">{{ number_format($service->price) }} TND</span>
                        <span class="text-gray-500 text-sm">{{ $service->delivery_days }} days</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-600">By {{ $service->seller->name }}</p>
                        </div>
                        <a href="{{ route('services.show', $service) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="mt-12" id="pagination-container">
        {{ $services->appends(request()->query())->links() }}
    </div>
</div>

<script>
    const searchInput = document.getElementById('ajax-search');
    const searchResults = document.getElementById('search-results');
    const servicesGrid = document.getElementById('services-grid');
    const paginationContainer = document.getElementById('pagination-container');
    const searchLoading = document.getElementById('search-loading');
    let searchTimeout;

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length > 0) {
                if (searchLoading) searchLoading.classList.remove('hidden');
                if (servicesGrid) servicesGrid.classList.add('hidden');
                if (paginationContainer) paginationContainer.classList.add('hidden');
                if (searchResults) searchResults.classList.add('hidden');
                
                searchTimeout = setTimeout(function() {
                    fetch(`/search/ajax?search=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            if (searchLoading) searchLoading.classList.add('hidden');
                            
                            if (data.success && searchResults) {
                                searchResults.innerHTML = data.html;
                                searchResults.classList.remove('hidden');
                            } else if (!data.success && searchResults) {
                                searchResults.innerHTML = '<div class="col-span-full text-center py-12 text-red-500">Error loading results. Please try again.</div>';
                                searchResults.classList.remove('hidden');
                            }
                        })
                        .catch(error => {
                            console.error('Fetch error:', error);
                            if (searchLoading) searchLoading.classList.add('hidden');
                            if (searchResults) {
                                searchResults.innerHTML = '<div class="col-span-full text-center py-12 text-red-500">Network error. Please try again.</div>';
                                searchResults.classList.remove('hidden');
                            }
                        });
                }, 500);
            } else {
                if (searchResults) {
                    searchResults.classList.add('hidden');
                    searchResults.innerHTML = '';
                }
                if (servicesGrid) servicesGrid.classList.remove('hidden');
                if (paginationContainer) paginationContainer.classList.remove('hidden');
                if (searchLoading) searchLoading.classList.add('hidden');
            }
        });
    }
</script>
@endsection
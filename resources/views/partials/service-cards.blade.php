@if($services->count() > 0)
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
                <h3 class="text-xl font-bold mt-2 mb-2">{{ $service->title }}</h3>
                <p class="text-gray-600 text-sm mb-4">{{ Str::limit($service->description, 80) }}</p>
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
@else
    <div class="col-span-full text-center py-12">
        <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        <p class="text-gray-500 text-lg">No services found</p>
        <p class="text-gray-400">Try a different search term</p>
    </div>
@endif
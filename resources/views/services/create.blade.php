@extends('layouts.app')

@section('title', 'Post a Service')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-2">Post a New Service</h1>
        <p class="text-gray-600 mb-6">Share your skills with clients worldwide</p>
        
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
        
        <form method="POST" action="{{ route('services.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Service Title *</label>
                <input type="text" name="title" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" placeholder="e.g., Laravel E-commerce Website Development" required>
                <p class="text-sm text-gray-500 mt-1">Be specific and descriptive (min 5 characters)</p>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Category *</label>
                <select name="category_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Description *</label>
                <textarea name="description" rows="6" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" placeholder="Describe your service in detail. What will you deliver? What's included?" required></textarea>
                <p class="text-sm text-gray-500 mt-1">Detailed descriptions get more orders (min 20 characters)</p>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Price (TND) *</label>
                    <input type="number" name="price" step="0.01" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" placeholder="99.99" required>
                    <p class="text-sm text-gray-500 mt-1">Price in Tunisian Dinar (TND)</p>
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Delivery Time *</label>
                    <input type="number" name="delivery_days" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" placeholder="7" required>
                    <p class="text-sm text-gray-500 mt-1">Number of days to complete</p>
                    @error('delivery_days')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Service Image</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition">
                    <input type="file" name="image" accept="image/*" class="hidden" id="imageInput">
                    <label for="imageInput" class="cursor-pointer">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-gray-500">Click to upload an image</p>
                        <p class="text-xs text-gray-400 mt-1">PNG, JPG, GIF up to 2MB</p>
                    </label>
                </div>
                <div id="imagePreview" class="mt-3 hidden">
                    <img id="preview" class="w-32 h-32 object-cover rounded-lg">
                </div>
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                Publish Service
            </button>
        </form>
    </div>

    <script>
        document.getElementById('imageInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('preview');
                    preview.src = event.target.result;
                    document.getElementById('imagePreview').classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</div>
@endsection
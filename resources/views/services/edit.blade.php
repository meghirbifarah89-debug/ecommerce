<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service - DevMarket</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div>
                    <a href="/" class="text-2xl font-bold text-blue-600">DevMarket</a>
                </div>
                <div class="flex space-x-4">
                    <a href="/" class="text-gray-700 hover:text-blue-600">Home</a>
                    <a href="/cart" class="text-gray-700 hover:text-blue-600">Cart</a>
                    <a href="/dashboard" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                    <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-blue-600">Profile</a>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-700 hover:text-blue-600">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Edit Service Form -->
    <div class="max-w-3xl mx-auto mt-10 mb-10 bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-2">Edit Service</h1>
        <p class="text-gray-600 mb-6">Update your service information</p>
        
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
        
        <form method="POST" action="{{ route('services.update', $service) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Title -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Service Title *</label>
                <input type="text" name="title" value="{{ old('title', $service->title) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                <p class="text-sm text-gray-500 mt-1">Be specific and descriptive (min 5 characters)</p>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Category -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Category *</label>
                <select name="category_id" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $service->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Description -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Description *</label>
                <textarea name="description" rows="6" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>{{ old('description', $service->description) }}</textarea>
                <p class="text-sm text-gray-500 mt-1">Detailed descriptions get more orders (min 20 characters)</p>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Price and Delivery Days -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Price (TND) *</label>
                    <input type="number" name="price" step="0.01" value="{{ old('price', $service->price) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Delivery Time *</label>
                    <input type="number" name="delivery_days" value="{{ old('delivery_days', $service->delivery_days) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-600" required>
                    <p class="text-sm text-gray-500 mt-1">Number of days to complete</p>
                    @error('delivery_days')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Current Image -->
            @if($service->image)
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Current Image</label>
                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="w-32 h-32 object-cover rounded-lg">
                </div>
            @endif
            
            <!-- Image Upload -->
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Change Image (optional)</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition">
                    <input type="file" name="image" accept="image/*" class="hidden" id="imageInput">
                    <label for="imageInput" class="cursor-pointer">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-gray-500">Click to upload a new image</p>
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
            
            <!-- Submit Button -->
            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                    Update Service
                </button>
                <a href="{{ route('dashboard') }}" class="flex-1 bg-gray-500 text-white py-3 rounded-lg hover:bg-gray-600 transition text-center font-semibold">
                    Cancel
                </a>
            </div>
        </form>
        
        <!-- Delete Form -->
        <div class="mt-8 pt-6 border-t">
            <h3 class="text-red-600 font-bold mb-2">Danger Zone</h3>
            <p class="text-gray-600 text-sm mb-4">Once you delete your service, there is no going back.</p>
            <form method="POST" action="{{ route('services.destroy', $service) }}" onsubmit="return confirm('Are you sure you want to delete this service?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                    Delete Service
                </button>
            </form>
        </div>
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

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2025 DevMarket. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
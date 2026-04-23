@extends('layouts.admin')

@section('title', 'Manage Services')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Manage Services</h1>
        <p class="text-gray-600">Total: {{ $services->total() }} services</p>
    </div>
    
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left">ID</th>
                    <th class="px-6 py-3 text-left">Title</th>
                    <th class="px-6 py-3 text-left">Seller</th>
                    <th class="px-6 py-3 text-left">Category</th>
                    <th class="px-6 py-3 text-center">Price</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">#{{ $service->id }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('services.show', $service) }}" target="_blank" class="text-blue-600 hover:underline">
                                {{ $service->title }}
                            </a>
                        </td>
                        <td class="px-6 py-4">{{ $service->seller->name }}</td>
                        <td class="px-6 py-4">{{ $service->category->name }}</td>
                        <td class="px-6 py-4 text-center">${{ number_format($service->price) }}</td>
                        <td class="px-6 py-4 text-center">
                            <form method="POST" action="{{ route('admin.services.status', $service) }}" class="inline">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="px-2 py-1 border rounded text-sm">
                                    <option value="active" {{ $service->status == 'active' ? 'selected' : '' }} class="text-green-600">Active</option>
                                    <option value="pending" {{ $service->status == 'pending' ? 'selected' : '' }} class="text-yellow-600">Pending</option>
                                    <option value="inactive" {{ $service->status == 'inactive' ? 'selected' : '' }} class="text-red-600">Inactive</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <form method="POST" action="{{ route('admin.services.delete', $service) }}" onsubmit="return confirm('Delete this service?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="mt-6">
        {{ $services->links() }}
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Notifications</h1>
        @if($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.markAllRead') }}">
                @csrf
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Mark All as Read ({{ $unreadCount }})
                </button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($notifications->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @foreach($notifications as $notification)
                <div class="border-b hover:bg-gray-50 transition {{ $notification->is_read ? '' : 'bg-blue-50' }}">
                    <div class="p-6">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    @if($notification->type == 'order')
                                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Order</span>
                                    @elseif($notification->type == 'review')
                                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Review</span>
                                    @elseif($notification->type == 'success')
                                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Success</span>
                                    @else
                                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">Info</span>
                                    @endif
                                    <span class="text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</span>
                                    @if(!$notification->is_read)
                                        <span class="bg-red-500 text-white px-2 py-0.5 rounded text-xs">New</span>
                                    @endif
                                </div>
                                <h3 class="font-bold text-lg">{{ $notification->title }}</h3>
                                <p class="text-gray-600 mt-1">{{ $notification->message }}</p>
                                @if($notification->link)
                                    <a href="{{ $notification->link }}" class="text-blue-600 text-sm mt-2 inline-block hover:underline">View Details →</a>
                                @endif
                            </div>
                            <div class="flex gap-2">
                                @if(!$notification->is_read)
                                    <form method="POST" action="{{ route('notifications.markRead', $notification) }}">
                                        @csrf
                                        <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">Mark Read</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('notifications.destroy', $notification) }}" onsubmit="return confirm('Delete this notification?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            <p class="text-gray-500 text-lg">No notifications yet</p>
            <p class="text-gray-400 mt-2">When you receive notifications, they will appear here</p>
        </div>
    @endif
</div>
@endsection
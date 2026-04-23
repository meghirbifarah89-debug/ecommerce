<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
  public function index()
{
    if (auth()->user()->isAdmin()) {
        // Admin can see all notifications
        $notifications = Notification::latest()->paginate(20);
        $unreadCount = Notification::where('is_read', false)->count();
    } else {
        // Users see only their notifications
        $notifications = Notification::where('user_id', auth()->id())->latest()->paginate(20);
        $unreadCount = Notification::where('user_id', auth()->id())->where('is_read', false)->count();
    }
    
    return view('notifications.index', compact('notifications', 'unreadCount'));
}

    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized');
        }
        
        $notification->markAsRead();
        return redirect()->back()->with('success', 'Notification marked as read');
    }

    public function markAllAsRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
        
        return redirect()->back()->with('success', 'All notifications marked as read');
    }

    public function destroy(Notification $notification)
    {
        if ($notification->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized');
        }
        
        $notification->delete();
        return redirect()->back()->with('success', 'Notification deleted');
    }

    public function getUnreadCount()
    {
        $count = Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();
        
        return response()->json(['count' => $count]);
    }
}
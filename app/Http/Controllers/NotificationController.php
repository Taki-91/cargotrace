<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:read,unread',
        ]);

        $user = auth()->user();

        $query = $user->notifications();

        // Search notification content
        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where('data', 'LIKE', "%{$search}%");
        }

        // Filter notification status
        if (!empty($validated['status'])) {
            if ($validated['status'] === 'unread') {
                $query->whereNull('read_at');
            } elseif ($validated['status'] === 'read') {
                $query->whereNotNull('read_at');
            }
        }

        $notifications = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $unreadCount = $user
            ->unreadNotifications()
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    public function markAsRead(string $id)
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return back()->with(
            'success',
            'Notification marked as read.'
        );
    }

    public function markAllAsRead()
    {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return back()->with(
            'success',
            'All notifications marked as read.'
        );
    }
}

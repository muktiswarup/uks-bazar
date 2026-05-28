<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $vendor = auth('vendor')->user();
        if (!$vendor) {
            return redirect()->route('vendor.login');
        }

        $unreadNotifications = $vendor->unreadNotifications;
        $notifications = $vendor->notifications()->paginate(15);

        return view('vendor.notifications.index', compact('notifications', 'unreadNotifications'));
    }

    public function markAsRead($id)
    {
        $notification = auth('vendor')->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead()
    {
        auth('vendor')->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read.');
    }

    public function destroy($id)
    {
        $notification = auth('vendor')->user()->notifications()->findOrFail($id);
        $notification->delete();

        return back()->with('success', 'Notification deleted.');
    }
}

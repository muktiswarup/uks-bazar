<?php

namespace App\Http\Controllers;

use App\Models\NotificationLog;
use Illuminate\Http\Request;

class NotificationLogController extends Controller
{
    /**
     * Mark a specific notification log as read
     */
    public function markAsRead($id)
    {
        $log = NotificationLog::findOrFail($id);
        
        $log->update([
            'is_read' => true,
            'read_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read.'
        ]);
    }

    /**
     * Mark all notifications as read for a specific target
     */
    public function markAllAsRead(Request $request)
    {
        $target = $request->target; // e.g. 'admin', 'vendor_1'
        
        NotificationLog::where('target', $target)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read.'
        ]);
    }
}

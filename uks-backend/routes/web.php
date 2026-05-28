<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

Route::get('/', function () {
    return redirect()->route('admin.login');
});

Route::get('/storage-file/{path}', function ($path) {

    $filePath = storage_path('app/public/' . $path);

    if (!File::exists($filePath)) {
        abort(404);
    }

    // Serve the file with CORS headers so the frontend can load images
    // and cache headers for performance (cache for 24 hours)
    return Response::file($filePath, [
        'Access-Control-Allow-Origin' => '*',
        'Cache-Control'               => 'public, max-age=86400',
        'Expires'                     => gmdate('D, d M Y H:i:s', time() + 86400) . ' GMT',
    ]);

})->where('path', '.*');

Route::post('/notification-logs/mark-as-read/{id}', [App\Http\Controllers\NotificationLogController::class, 'markAsRead'])->name('notification-logs.mark-read');

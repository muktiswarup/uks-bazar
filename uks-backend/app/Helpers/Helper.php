<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class Helper
{
    public static function sayHello()
    {
        return "Hello World";
    }

    /**
     * Upload Single Image
     */
    public static function uploadImage($file, $folder = 'uploads', $disk = 'public')
    {
        if ($file instanceof UploadedFile) {

            // Create manager
            $manager = new ImageManager(new Driver());

            // Read image
            $image = $manager->read($file->getRealPath());

            // Resize
            $image->scale(width: 1200);

            // Reduce quality loop (~100KB target)
            $quality = 80;

            do {

                $encoded = $image->toJpeg($quality);

                $sizeKB = strlen($encoded) / 1024;

                $quality -= 5;
            } while ($sizeKB > 100 && $quality > 10);

            // Generate filename
            $filename = time() . '_' . uniqid() . '.jpg';

            // Store file
            Storage::disk($disk)->put(
                $folder . '/' . $filename,
                $encoded
            );

            return $folder . '/' . $filename;
        }

        return null;
    }

    /**
     * Upload Multiple Images
     */
    public static function uploadMultipleImages($files, $folder = 'uploads', $disk = 'public')
    {
        $paths = [];

        if (is_array($files)) {

            foreach ($files as $file) {

                if ($file instanceof UploadedFile) {
                    $paths[] = $file->store($folder, $disk);
                }
            }
        }

        return $paths;
    }

    /**
     * Upload and Compress Single Video (using Laravel FFmpeg)
     */
    public static function uploadVideo($file, $folder = 'uploads', $disk = 'public')
    {
        if ($file instanceof UploadedFile) {
            $filename = time() . '_' . uniqid() . '.mp4';
            $path = $folder . '/' . $filename;
            
            // Store temporarily
            $tempPath = $file->store('temp_videos', $disk);

            try {
                // Prepare compression format (H.264)
                $format = new \FFMpeg\Format\Video\X264();
                $format->setKiloBitrate(500); // Reduce quality/size

                \ProtoneMedia\LaravelFFMpeg\Support\FFMpeg::fromDisk($disk)
                    ->open($tempPath)
                    ->export()
                    ->toDisk($disk)
                    ->inFormat($format)
                    ->resize(854, 480) // Downscale to 480p to save space
                    ->save($path);

                // Delete temp file
                Storage::disk($disk)->delete($tempPath);

                return $path;
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("FFmpeg Compression failed: " . $e->getMessage());
                // Fallback to storing the original file if compression fails
                $fallbackPath = $file->storeAs($folder, time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension(), $disk);
                Storage::disk($disk)->delete($tempPath);
                return $fallbackPath;
            }
        }

        return null;
    }

    /**
     * Delete Image/Media
     */
    public static function deleteImage($path, $disk = 'public')
    {
        if ($path && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}

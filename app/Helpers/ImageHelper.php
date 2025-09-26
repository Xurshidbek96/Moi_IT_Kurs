<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageHelper
{
    /**
     * Upload image to specified directory
     *
     * @param UploadedFile $image
     * @param string $directory
     * @param string|null $oldImage
     * @return string
     */
    public static function uploadImage(UploadedFile $image, string $directory = 'images', ?string $oldImage = null): string
    {
        // Delete old image if exists
        if ($oldImage && $oldImage !== 'default.png') {
            self::deleteImage($oldImage, $directory);
        }

        // Generate unique filename
        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        
        // Create directory if it doesn't exist
        $fullPath = public_path($directory);
        if (!file_exists($fullPath)) {
            mkdir($fullPath, 0755, true);
        }

        // Move uploaded file
        $image->move($fullPath, $filename);

        return $filename;
    }

    /**
     * Delete image from specified directory
     *
     * @param string $filename
     * @param string $directory
     * @return bool
     */
    public static function deleteImage(string $filename, string $directory = 'images'): bool
    {
        $filePath = public_path($directory . '/' . $filename);
        
        if (file_exists($filePath) && $filename !== 'default.png') {
            return unlink($filePath);
        }

        return false;
    }

    /**
     * Get image URL
     *
     * @param string|null $filename
     * @param string $directory
     * @param string $default
     * @return string
     */
    public static function getImageUrl(?string $filename, string $directory = 'images', string $default = 'default.png'): string
    {
        if (!$filename || $filename === 'default.png') {
            return asset($directory . '/' . $default);
        }

        $filePath = public_path($directory . '/' . $filename);
        
        if (file_exists($filePath)) {
            return asset($directory . '/' . $filename);
        }

        return asset($directory . '/' . $default);
    }

    /**
     * Resize image (requires GD extension)
     *
     * @param string $sourcePath
     * @param string $destinationPath
     * @param int $maxWidth
     * @param int $maxHeight
     * @return bool
     */
    public static function resizeImage(string $sourcePath, string $destinationPath, int $maxWidth = 800, int $maxHeight = 600): bool
    {
        if (!extension_loaded('gd')) {
            return false;
        }

        $imageInfo = getimagesize($sourcePath);
        if (!$imageInfo) {
            return false;
        }

        list($originalWidth, $originalHeight, $imageType) = $imageInfo;

        // Calculate new dimensions
        $ratio = min($maxWidth / $originalWidth, $maxHeight / $originalHeight);
        $newWidth = (int)($originalWidth * $ratio);
        $newHeight = (int)($originalHeight * $ratio);

        // Create image resource based on type
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                $sourceImage = imagecreatefromjpeg($sourcePath);
                break;
            case IMAGETYPE_PNG:
                $sourceImage = imagecreatefrompng($sourcePath);
                break;
            case IMAGETYPE_GIF:
                $sourceImage = imagecreatefromgif($sourcePath);
                break;
            default:
                return false;
        }

        if (!$sourceImage) {
            return false;
        }

        // Create new image
        $newImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preserve transparency for PNG and GIF
        if ($imageType == IMAGETYPE_PNG || $imageType == IMAGETYPE_GIF) {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
            imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
        }

        // Resize image
        imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);

        // Save resized image
        $result = false;
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                $result = imagejpeg($newImage, $destinationPath, 90);
                break;
            case IMAGETYPE_PNG:
                $result = imagepng($newImage, $destinationPath);
                break;
            case IMAGETYPE_GIF:
                $result = imagegif($newImage, $destinationPath);
                break;
        }

        // Clean up memory
        imagedestroy($sourceImage);
        imagedestroy($newImage);

        return $result;
    }

    /**
     * Generate thumbnail
     *
     * @param string $sourcePath
     * @param string $thumbnailPath
     * @param int $size
     * @return bool
     */
    public static function generateThumbnail(string $sourcePath, string $thumbnailPath, int $size = 150): bool
    {
        return self::resizeImage($sourcePath, $thumbnailPath, $size, $size);
    }
}
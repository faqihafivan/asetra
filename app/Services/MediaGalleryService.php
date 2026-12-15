<?php

namespace App\Services;

use App\Models\MediaGallery;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaGalleryService
{
    /**
     * Store an uploaded image into a structured gallery folder, resize/compress if needed via GD,
     * and persist its metadata in media_galleries.
     */
    public function storePhoto(
        UploadedFile $file,
        string $category,
        string $title,
        int $userId,
        array $context = []
    ): MediaGallery {
        $year = date('Y');
        $subFolder = Str::slug($context['sub_folder'] ?? 'umum');
        $itemSlug = Str::slug($context['item_name'] ?? 'umum');
        $folderPath = "gallery/{$year}/{$category}/{$subFolder}/{$itemSlug}";
        $filename = 'IMG_' . date('YmdHis') . "_{$userId}_" . Str::random(5) . '.jpg';
        $relativePath = "{$folderPath}/{$filename}";

        Storage::disk('public')->makeDirectory($folderPath);
        $destinationPath = Storage::disk('public')->path($relativePath);

        $user = User::find($userId);
        $watermarkLabel = $context['watermark_label'] ?? $title;
        $skipServerWatermark = array_key_exists('skip_server_watermark', $context)
            ? (bool) $context['skip_server_watermark']
            : request()->boolean('client_watermarked');
        $processed = $this->processAndSaveImage(
            $file->getRealPath(),
            $destinationPath,
            $user?->name ?? 'Petugas',
            $watermarkLabel,
            !$skipServerWatermark
        );

        if (!$processed) {
            // Fallback direct store if GD cannot decode the file
            $stored = $file->storeAs($folderPath, $filename, 'public');
            $relativePath = $stored;
            $destinationPath = Storage::disk('public')->path($relativePath);
        }

        $fileSize = file_exists($destinationPath) ? filesize($destinationPath) : $file->getSize();

        /** @var Model|null $mediable */
        $mediable = $context['mediable'] ?? null;

        return MediaGallery::create([
            'title' => $title,
            'category' => $category,
            'file_path' => 'storage/' . $relativePath,
            'folder_path' => $folderPath,
            'file_size' => $fileSize,
            'mime_type' => 'image/jpeg',
            'taken_at' => now(),
            'captured_by' => $userId,
            'mediable_type' => $mediable ? get_class($mediable) : null,
            'mediable_id' => $mediable?->getKey(),
            'item_id' => $context['item_id'] ?? null,
            'funding_source_id' => $context['funding_source_id'] ?? null,
            'location_id' => $context['location_id'] ?? null,
            'notes' => $context['notes'] ?? null,
        ]);
    }

    /**
     * Resize (max width 1280px), compress JPEG to 80%, and add subtle audit bar if not already stamped client-side.
     */
    private function processAndSaveImage(string $sourcePath, string $destinationPath, string $userName, string $label, bool $addWatermark = true): bool
    {
        if (!function_exists('imagecreatefromstring')) {
            return false;
        }

        $raw = @file_get_contents($sourcePath);
        if ($raw === false) {
            return false;
        }

        $src = @imagecreatefromstring($raw);
        if (!$src) {
            return false;
        }

        $origW = imagesx($src);
        $origH = imagesy($src);
        $maxW = 1280;

        if ($origW > $maxW && $origW > 0) {
            $newW = $maxW;
            $newH = (int) round(($origH / $origW) * $newW);
            $dst = imagecreatetruecolor($newW, $newH);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($src);
        } else {
            $dst = $src;
            $newW = $origW;
            $newH = $origH;
        }

        if ($addWatermark) {
            $barHeight = max(24, (int) round($newH * 0.045));
            $overlay = imagecolorallocatealpha($dst, 15, 23, 42, 45);
            imagefilledrectangle($dst, 0, $newH - $barHeight, $newW, $newH, $overlay);
            $white = imagecolorallocate($dst, 255, 255, 255);
            $text = sprintf('SMKN 3 PALU | %s | Petugas: %s | %s', date('d/m/Y H:i'), $userName, Str::limit($label, 35, ''));
            $font = 3;
            $yText = max(2, $newH - (int) round(($barHeight + imagefontheight($font)) / 2));
            imagestring($dst, $font, 10, $yText, $text, $white);
        }

        $saved = imagejpeg($dst, $destinationPath, 80);
        imagedestroy($dst);

        return $saved;
    }
}

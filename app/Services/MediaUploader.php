<?php

namespace App\Services;

use App\Models\MediaFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MediaUploader
{
    public static function store(UploadedFile $file, string $folder = 'general', bool $registerInLibrary = false): string
    {
        $targetDir = public_path('uploads/' . trim($folder, '/'));
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $ext = $file->getClientOriginalExtension() ?: 'png';
        $filename = time() . '_' . Str::random(8) . '.' . strtolower($ext);
        $size = (int) ($file->getSize() ?? 0);
        $mime = $file->getClientMimeType();
        $originalName = $file->getClientOriginalName();

        $file->move($targetDir, $filename);
        $relativePath = 'uploads/' . trim($folder, '/') . '/' . $filename;

        if ($registerInLibrary) {
            MediaFile::create([
                'filename' => $filename,
                'original_name' => $originalName,
                'path' => $relativePath,
                'mime_type' => $mime,
                'size' => $size,
                'uploaded_by' => Auth::id(),
            ]);
        }

        return $relativePath;
    }
}

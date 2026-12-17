<?php

namespace App\Http\Controllers\Admin;

use App\Models\MediaFile;
use App\Services\ActivityLogger;
use App\Services\MediaUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaController extends AdminBaseController
{
    public function index(): View
    {
        return view('admin.media.index', [
            'files' => MediaFile::with('uploader')->latest()->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'min:1'],
            'files.*' => ['file', 'max:10240'],
        ]);

        $count = 0;
        foreach ($request->file('files', []) as $file) {
            MediaUploader::store($file, 'library', true);
            $count++;
        }

        ActivityLogger::log('UPLOAD', 'Media Library', "Uploaded {$count} media asset(s).");

        return back()->with('admin_success', "{$count} file(s) uploaded to Media Library.");
    }

    public function destroy(MediaFile $medium): RedirectResponse
    {
        $name = $medium->original_name;
        $fullPath = public_path($medium->path);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
        $medium->delete();

        ActivityLogger::log('DELETE', 'Media Library', "Deleted media asset '{$name}'.");

        return back()->with('admin_success', 'Media asset removed.');
    }
}

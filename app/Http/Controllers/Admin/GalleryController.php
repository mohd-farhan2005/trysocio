<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\Category;
use App\Models\GalleryItem;
use App\Services\ActivityLogger;
use App\Services\MediaUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends AdminBaseController
{
    public function index(Request $request): View
    {
        $query = GalleryItem::with(['category', 'branch'])->orderBy('display_order')->latest();

        if ($catId = $request->input('category_id')) {
            $query->where('category_id', $catId);
        }
        if ($branchId = $request->input('branch_id')) {
            $query->where('branch_id', $branchId);
        }

        return view('admin.gallery.index', [
            'items' => $query->paginate(16)->withQueryString(),
            'categories' => Category::where('type', 'gallery')->orderBy('display_order')->get(),
            'branches' => Branch::orderBy('display_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.gallery.create', [
            'categories' => Category::where('type', 'gallery')->orderBy('display_order')->get(),
            'branches' => Branch::orderBy('display_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'image' => ['required', 'image', 'max:5120'],
            'description' => ['nullable', 'string'],
            'display_order' => ['nullable', 'integer'],
        ]);

        $data['image'] = MediaUploader::store($request->file('image'), 'gallery');
        $data['display_order'] = (int) ($data['display_order'] ?? 0);
        $data['is_featured_home'] = $request->boolean('is_featured_home');
        $data['is_active'] = true;

        $item = GalleryItem::create($data);
        ActivityLogger::log('CREATE', 'Gallery', "Uploaded gallery photo '{$item->title}'.");

        return redirect()->route('admin.gallery.index')->with('admin_success', 'Gallery image uploaded.');
    }

    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        $title = $gallery->title;
        $gallery->delete();
        ActivityLogger::log('DELETE', 'Gallery', "Deleted gallery image '{$title}'.");

        return back()->with('admin_success', 'Gallery image deleted.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = array_filter(array_map('intval', $request->input('ids', [])));
        if ($ids) {
            GalleryItem::whereIn('id', $ids)->delete();
            ActivityLogger::log('DELETE', 'Gallery', 'Bulk deleted ' . count($ids) . ' gallery images.');
        }

        return back()->with('admin_success', 'Selected gallery images deleted.');
    }
}

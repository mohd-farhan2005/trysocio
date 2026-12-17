<?php

namespace App\Http\Controllers\Admin;

use App\Models\Placement;
use App\Services\ActivityLogger;
use App\Services\MediaUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlacementController extends AdminBaseController
{
    public function index(): View
    {
        return view('admin.placements.index', [
            'placements' => Placement::orderBy('display_order')->latest()->paginate(16),
        ]);
    }

    public function create(): View
    {
        return view('admin.placements.form', [
            'placement' => new Placement(['is_active' => true, 'is_featured_home' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'max:4096'],
            'title' => ['nullable', 'string', 'max:160'],
            'person_name' => ['nullable', 'string', 'max:140'],
            'company_name' => ['nullable', 'string', 'max:160'],
            'role' => ['nullable', 'string', 'max:140'],
            'display_order' => ['nullable', 'integer'],
        ]);

        $count = 0;
        foreach ($request->file('images', []) as $file) {
            $path = MediaUploader::store($file, 'placements');
            Placement::create([
                'title' => $request->input('title'),
                'person_name' => $request->input('person_name'),
                'company_name' => $request->input('company_name'),
                'role' => $request->input('role'),
                'image' => $path,
                'display_order' => (int) $request->input('display_order', 0),
                'is_featured_home' => $request->boolean('is_featured_home', true),
                'is_active' => $request->boolean('is_active', true),
            ]);
            $count++;
        }

        ActivityLogger::log('CREATE', 'Placements', "Uploaded {$count} placement/result image(s).");

        return redirect()->route('admin.placements.index')->with('admin_success', "{$count} placement item(s) saved.");
    }

    public function destroy(Placement $placement): RedirectResponse
    {
        $placement->delete();
        ActivityLogger::log('DELETE', 'Placements', "Deleted placement #{$placement->id}.");

        return back()->with('admin_success', 'Placement deleted.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = array_filter(array_map('intval', $request->input('ids', [])));
        if ($ids) {
            Placement::whereIn('id', $ids)->delete();
            ActivityLogger::log('DELETE', 'Placements', 'Bulk deleted ' . count($ids) . ' placement items.');
        }

        return back()->with('admin_success', 'Selected items deleted.');
    }
}

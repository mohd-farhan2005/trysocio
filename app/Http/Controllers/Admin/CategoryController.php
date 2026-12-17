<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends AdminBaseController
{
    public function index(Request $request): View
    {
        $type = in_array($request->input('type'), ['service', 'blog', 'gallery'], true)
            ? $request->input('type')
            : 'service';

        return view('admin.categories.index', [
            'type' => $type,
            'categories' => Category::where('type', $type)
                ->withCount(['programs', 'blogs', 'galleryItems'])
                ->orderBy('display_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:service,blog,gallery'],
            'name' => ['required', 'string', 'max:140'],
            'slug' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'display_order' => ['nullable', 'integer'],
        ]);

        $data['slug'] = $this->uniqueSlug(Category::class, $data['slug'] ?? null, $data['name'], null, ['type' => $data['type']]);
        $data['display_order'] = (int) ($data['display_order'] ?? 0);

        $cat = Category::create($data);
        ActivityLogger::log('CREATE', 'Categories', "Created {$cat->type} category '{$cat->name}'.");

        return redirect()->route('admin.categories.index', ['type' => $cat->type])
            ->with('admin_success', 'Category added.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'slug' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'display_order' => ['nullable', 'integer'],
        ]);

        $data['slug'] = $this->uniqueSlug(Category::class, $data['slug'] ?? null, $data['name'], $category->id, ['type' => $category->type]);
        $data['display_order'] = (int) ($data['display_order'] ?? 0);
        $category->update($data);

        ActivityLogger::log('UPDATE', 'Categories', "Updated category '{$category->name}'.");

        return back()->with('admin_success', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $name = $category->name;
        $type = $category->type;
        $category->delete();
        ActivityLogger::log('DELETE', 'Categories', "Deleted {$type} category '{$name}'.");

        return back()->with('admin_success', 'Category deleted.');
    }
}

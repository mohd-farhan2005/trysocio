<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use App\Models\Category;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends AdminBaseController
{
    public function index(Request $request): View
    {
        $query = Blog::with('category')->latest();

        if ($search = trim((string) $request->input('search'))) {
            $query->where('title', 'like', "%{$search}%");
        }
        if ($catId = $request->input('category_id')) {
            $query->where('category_id', $catId);
        }
        if ($request->filled('status')) {
            $query->where('is_published', $request->input('status') === 'published');
        }

        return view('admin.blogs.index', [
            'blogs' => $query->paginate(12)->withQueryString(),
            'categories' => Category::where('type', 'blog')->orderBy('display_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.blogs.form', [
            'blog' => new Blog(['is_published' => true, 'author_name' => 'Trysocio Team', 'reading_time' => '4 min read']),
            'categories' => Category::where('type', 'blog')->orderBy('display_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBlog($request);
        $data['slug'] = $this->uniqueSlug(Blog::class, $data['slug'] ?? null, $data['title']);
        $data['featured_image'] = $this->uploadIfPresent($request, 'featured_image', 'blogs');

        $blog = Blog::create($data);
        ActivityLogger::log('CREATE', 'Blogs', "Published article '{$blog->title}'.");

        return redirect()->route('admin.blogs.index')->with('admin_success', 'Article saved.');
    }

    public function edit(Blog $blog): View
    {
        return view('admin.blogs.form', [
            'blog' => $blog,
            'categories' => Category::where('type', 'blog')->orderBy('display_order')->get(),
        ]);
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $data = $this->validateBlog($request);
        $data['slug'] = $this->uniqueSlug(Blog::class, $data['slug'] ?? null, $data['title'], $blog->id);
        $data['featured_image'] = $this->uploadIfPresent($request, 'featured_image', 'blogs', $blog->featured_image);

        $blog->update($data);
        ActivityLogger::log('UPDATE', 'Blogs', "Updated article '{$blog->title}'.");

        return redirect()->route('admin.blogs.index')->with('admin_success', 'Article updated.');
    }

    public function toggleStatus(Blog $blog): RedirectResponse
    {
        return $this->toggleColumn($blog, 'is_published', 'Blogs', $blog->title);
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $title = $blog->title;
        $blog->delete();
        ActivityLogger::log('DELETE', 'Blogs', "Deleted article '{$title}'.");

        return back()->with('admin_success', 'Article deleted.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = array_filter(array_map('intval', $request->input('ids', [])));
        if ($ids) {
            Blog::whereIn('id', $ids)->delete();
            ActivityLogger::log('DELETE', 'Blogs', 'Bulk deleted ' . count($ids) . ' articles.');
        }

        return back()->with('admin_success', 'Selected articles deleted.');
    }

    private function validateBlog(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'short_description' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'author_name' => ['nullable', 'string', 'max:120'],
            'reading_time' => ['nullable', 'string', 'max:40'],
            'seo_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'featured_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }
}

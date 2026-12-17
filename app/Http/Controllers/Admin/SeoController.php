<?php

namespace App\Http\Controllers\Admin;

use App\Models\SeoPage;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeoController extends AdminBaseController
{
    public function index(): View
    {
        return view('admin.seo.index', [
            'pages' => SeoPage::orderBy('id')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'page_key' => ['required', 'exists:seo_pages,page_key'],
            'seo_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'meta_robots' => ['required', 'string', 'max:60'],
            'og_title' => ['nullable', 'string', 'max:200'],
        ]);

        $page = SeoPage::where('page_key', $data['page_key'])->firstOrFail();
        $page->update($data);

        ActivityLogger::log('UPDATE', 'SEO & Sitemap', "Updated SEO settings for '{$page->page_label}'.");

        return back()->with('admin_success', "SEO settings saved for {$page->page_label}.");
    }
}

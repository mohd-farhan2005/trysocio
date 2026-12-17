@extends('layouts.admin')

@section('title', 'SEO & Sitemap')
@section('page_title', 'SEO Meta Tags & Social Sharing')
@section('page_subtitle', 'Configure per-page SEO title, meta description, canonical URL, and robots directives')

@section('content')
    <div class="grid gap-6 md:grid-cols-2">
        @foreach ($pages as $page)
            <div class="glass-card rounded-2xl p-6">
                <h2 class="font-display text-base font-bold text-white">{{ $page->page_label }}</h2>
                <form action="{{ route('admin.seo.update') }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <input type="hidden" name="page_key" value="{{ $page->page_key }}">
                    <div><label class="admin-label">SEO Title</label><input type="text" name="seo_title" value="{{ $page->seo_title }}" class="admin-input"></div>
                    <div><label class="admin-label">Meta Description</label><textarea name="meta_description" rows="2" class="admin-input">{{ $page->meta_description }}</textarea></div>
                    <div><label class="admin-label">Meta Keywords</label><input type="text" name="meta_keywords" value="{{ $page->meta_keywords }}" class="admin-input"></div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div><label class="admin-label">Canonical URL</label><input type="url" name="canonical_url" value="{{ $page->canonical_url }}" class="admin-input"></div>
                        <div>
                            <label class="admin-label">Meta Robots</label>
                            <select name="meta_robots" class="admin-input">
                                @foreach (['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'] as $rb)
                                    <option value="{{ $rb }}" @selected($page->meta_robots === $rb)>{{ $rb }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div><label class="admin-label">OG Title</label><input type="text" name="og_title" value="{{ $page->og_title }}" class="admin-input"></div>
                    <button type="submit" class="btn-brand rounded-xl px-5 py-2.5 text-xs font-semibold">Save {{ $page->page_label }} SEO</button>
                </form>
            </div>
        @endforeach
    </div>
@endsection

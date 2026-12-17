@extends('layouts.admin')

@section('title', $blog->exists ? 'Edit Article' : 'Write New Article')
@section('page_title', $blog->exists ? 'Edit Article' : 'Write New Blog Article')

@section('content')
    <div class="mb-5"><a href="{{ route('admin.blogs.index') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">&larr; Back to Articles</a></div>

    <form action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-12">
        @csrf
        @if ($blog->exists) @method('PUT') @endif

        <div class="space-y-6 lg:col-span-8">
            <div class="glass-card rounded-2xl p-6 space-y-4">
                <div><label class="admin-label">Article Title *</label><input type="text" name="title" value="{{ old('title', $blog->title) }}" required class="admin-input"></div>
                <div><label class="admin-label">Slug (optional)</label><input type="text" name="slug" value="{{ old('slug', $blog->slug) }}" class="admin-input"></div>
                <div><label class="admin-label">Short Description</label><textarea name="short_description" rows="2" class="admin-input">{{ old('short_description', $blog->short_description) }}</textarea></div>
                <div><label class="admin-label">Article Content</label><textarea name="content" rows="8" class="admin-input">{{ old('content', $blog->content) }}</textarea></div>
            </div>

            <div class="glass-card rounded-2xl p-6 space-y-3">
                <h2 class="font-display text-base font-bold text-white">SEO Settings</h2>
                <div><label class="admin-label">SEO Title</label><input type="text" name="seo_title" value="{{ old('seo_title', $blog->seo_title) }}" class="admin-input"></div>
                <div><label class="admin-label">Meta Description</label><textarea name="meta_description" rows="2" class="admin-input">{{ old('meta_description', $blog->meta_description) }}</textarea></div>
                <div><label class="admin-label">Meta Keywords</label><input type="text" name="meta_keywords" value="{{ old('meta_keywords', $blog->meta_keywords) }}" class="admin-input"></div>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <div class="glass-card rounded-2xl p-6 space-y-4">
                <div>
                    <label class="admin-label">Category</label>
                    <select name="category_id" class="admin-input">
                        <option value="">Uncategorized</option>
                        @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $blog->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div><label class="admin-label">Author Name</label><input type="text" name="author_name" value="{{ old('author_name', $blog->author_name) }}" class="admin-input"></div>
                <div><label class="admin-label">Reading Time</label><input type="text" name="reading_time" value="{{ old('reading_time', $blog->reading_time) }}" class="admin-input"></div>
                <div><label class="admin-label">Featured Image</label><input type="file" name="featured_image" accept="image/*" class="admin-input text-xs"></div>
                <label class="flex items-center gap-2 text-sm text-slate-200"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $blog->is_published))> Published</label>
                <label class="flex items-center gap-2 text-sm text-slate-200"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $blog->is_featured))> Featured</label>
                <button type="submit" class="btn-brand w-full rounded-xl px-5 py-3 text-xs font-semibold">Save &amp; Publish Article</button>
            </div>
        </div>
    </form>
@endsection

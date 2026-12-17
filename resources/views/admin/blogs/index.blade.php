@extends('layouts.admin')

@section('title', 'Blogs & Articles')
@section('page_title', 'Blogs & Articles Management')
@section('page_subtitle', 'Publish, filter, and bulk manage agency articles')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap gap-2.5">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..." class="admin-input w-52">
            <select name="category_id" class="admin-input w-44">
                <option value="">All Categories</option>
                @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>@endforeach
            </select>
            <select name="status" class="admin-input w-36">
                <option value="">All Status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
            <button type="submit" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">Filter</button>
            <a href="{{ route('admin.blogs.index') }}" class="btn-ghost-dark rounded-xl px-3 py-2 text-xs font-semibold">Reset</a>
        </form>
        <div class="flex gap-2">
            <a href="{{ route('admin.categories.index', ['type' => 'blog']) }}" class="btn-ghost-dark rounded-xl px-4 py-2.5 text-xs font-semibold">Categories</a>
            <a href="{{ route('admin.blogs.create') }}" class="btn-brand rounded-xl px-5 py-2.5 text-xs font-semibold">+ Write New Article</a>
        </div>
    </div>

    <form action="{{ route('admin.blogs.bulk-destroy') }}" method="POST" class="mt-6">
        @csrf
        <div class="mb-3 flex justify-end">
            <button type="submit" onclick="return confirm('Delete selected articles?')" class="rounded-xl border border-brand-red/35 bg-brand-red/15 px-4 py-2 text-xs font-semibold text-brand-red-light">Delete Selected</button>
        </div>
        <div class="glass-card overflow-hidden rounded-2xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-400">
                            <th class="px-4 py-3.5 w-10"></th>
                            <th class="px-4 py-3.5">Article Title &amp; Slug</th>
                            <th class="px-4 py-3.5">Category</th>
                            <th class="px-4 py-3.5">Author &amp; Read Time</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach ($blogs as $blog)
                            <tr>
                                <td class="px-4 py-3.5"><input type="checkbox" name="ids[]" value="{{ $blog->id }}"></td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-white">{{ $blog->title }}</p>
                                    <p class="font-mono text-xs text-slate-400">{{ $blog->slug }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-300">{{ $blog->category?->name ?? '—' }}</td>
                                <td class="px-4 py-3.5 text-xs text-slate-300">{{ $blog->author_name }} &bull; {{ $blog->reading_time }}</td>
                                <td class="px-4 py-3.5">
                                    <a href="{{ route('admin.blogs.edit', $blog) }}" class="rounded-full border px-2.5 py-0.5 text-xs {{ $blog->is_published ? 'border-emerald-400/35 bg-emerald-500/15 text-emerald-200' : 'border-slate-600 text-slate-400' }}">
                                        {{ $blog->is_published ? 'Published' : 'Draft' }}
                                    </a>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <a href="{{ route('admin.blogs.edit', $blog) }}" class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-white">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($blogs->hasPages())<div class="border-t border-white/10 px-5 py-4">{{ $blogs->links() }}</div>@endif
        </div>
    </form>
@endsection

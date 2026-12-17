@extends('layouts.admin')

@section('title', 'Categories Management')
@section('page_title', 'Categories Management')
@section('page_subtitle', 'Manage Service/Course, Blog, and Gallery categories')

@section('content')
    <div class="mb-6 flex flex-wrap gap-2">
        @foreach (['service' => 'Service & Course Categories', 'blog' => 'Blog Categories', 'gallery' => 'Gallery Categories'] as $k => $label)
            <a href="{{ route('admin.categories.index', ['type' => $k]) }}" class="rounded-xl px-4 py-2 text-xs font-semibold {{ $type === $k ? 'btn-brand' : 'btn-ghost-dark' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="glass-card rounded-2xl p-6 lg:col-span-4">
            <h2 class="font-display text-base font-bold text-white">Add New Category</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <div><label class="admin-label">Category Name *</label><input type="text" name="name" required class="admin-input"></div>
                <div><label class="admin-label">Slug (optional)</label><input type="text" name="slug" class="admin-input"></div>
                <div><label class="admin-label">Description</label><textarea name="description" rows="2" class="admin-input"></textarea></div>
                <div><label class="admin-label">Display Order</label><input type="number" name="display_order" value="0" class="admin-input"></div>
                <button type="submit" class="btn-brand w-full rounded-xl px-5 py-2.5 text-xs font-semibold">Save Category</button>
            </form>
        </div>

        <div class="glass-card overflow-hidden rounded-2xl lg:col-span-8">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-400">
                        <th class="px-5 py-3.5">Category Name</th>
                        <th class="px-5 py-3.5">Slug</th>
                        <th class="px-5 py-3.5">Items</th>
                        <th class="px-5 py-3.5">Order</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse ($categories as $cat)
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-white">{{ $cat->name }}</td>
                            <td class="px-5 py-3.5 font-mono text-xs text-brand-blue-light">{{ $cat->slug }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $cat->programs_count + $cat->blogs_count + $cat->gallery_items_count }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $cat->display_order }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Delete category?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-brand-red/30 bg-brand-red/10 px-3 py-1.5 text-xs font-medium text-brand-red-light">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-xs text-slate-400">No categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

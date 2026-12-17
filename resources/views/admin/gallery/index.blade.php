@extends('layouts.admin')

@section('title', 'Gallery Management')
@section('page_title', 'Gallery Management')
@section('page_subtitle', 'Filter photos by category or office and manage gallery assets')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap gap-2.5">
            <select name="category_id" class="admin-input w-44">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)<option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>@endforeach
            </select>
            <select name="branch_id" class="admin-input w-44">
                <option value="">All Branches</option>
                @foreach ($branches as $b)<option value="{{ $b->id }}" @selected(request('branch_id') == $b->id)>{{ $b->city }}</option>@endforeach
            </select>
            <button type="submit" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">Filter</button>
            <a href="{{ route('admin.gallery.index') }}" class="btn-ghost-dark rounded-xl px-3 py-2 text-xs font-semibold">Reset</a>
        </form>
        <div class="flex gap-2">
            <a href="{{ route('admin.categories.index', ['type' => 'gallery']) }}" class="btn-ghost-dark rounded-xl px-4 py-2.5 text-xs font-semibold">Categories</a>
            <a href="{{ route('admin.gallery.create') }}" class="btn-brand rounded-xl px-5 py-2.5 text-xs font-semibold">+ Upload Photo</a>
        </div>
    </div>

    <form action="{{ route('admin.gallery.bulk-destroy') }}" method="POST" class="mt-6">
        @csrf
        <div class="mb-4 flex justify-end">
            <button type="submit" onclick="return confirm('Delete selected photos?')" class="rounded-xl border border-brand-red/35 bg-brand-red/15 px-4 py-2 text-xs font-semibold text-brand-red-light">Delete Selected</button>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($items as $item)
                <div class="glass-card overflow-hidden rounded-2xl p-3">
                    <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" class="h-44 w-full rounded-xl object-cover">
                    <div class="mt-3 flex items-center justify-between text-xs">
                        <label class="inline-flex items-center gap-2 text-white font-medium">
                            <input type="checkbox" name="ids[]" value="{{ $item->id }}">
                            {{ $item->title }}
                        </label>
                        <span class="text-slate-400">{{ $item->branch?->city }}</span>
                    </div>
                </div>
            @empty
                <div class="glass-card col-span-full rounded-2xl p-8 text-center text-sm text-slate-400">No gallery photos uploaded yet.</div>
            @endforelse
        </div>
    </form>
@endsection

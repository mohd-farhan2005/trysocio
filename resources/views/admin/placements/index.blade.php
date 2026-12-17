@extends('layouts.admin')

@section('title', 'Placements & Client Showcase')
@section('page_title', 'Placements & Client Showcase')
@section('page_subtitle', 'Quick multi-image upload, featured toggle, and bulk management')

@section('content')
    <div class="glass-card rounded-2xl p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-display text-base font-bold text-white">Quick Upload Placement / Showcase Image(s)</h2>
            <a href="{{ route('admin.placements.create') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">+ Add with Full Details</a>
        </div>
        <form action="{{ route('admin.placements.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 flex flex-wrap items-center gap-3">
            @csrf
            <input type="file" name="images[]" multiple required accept="image/*" class="admin-input max-w-md text-xs">
            <button type="submit" class="btn-brand rounded-xl px-5 py-2.5 text-xs font-semibold">Upload Image(s) Now</button>
        </form>
    </div>

    <form action="{{ route('admin.placements.bulk-destroy') }}" method="POST" class="mt-6">
        @csrf
        <div class="mb-4 flex items-center justify-between">
            <p class="text-xs text-slate-400">All Items ({{ $placements->total() }})</p>
            <button type="submit" onclick="return confirm('Delete selected items?')" class="rounded-xl border border-brand-red/35 bg-brand-red/15 px-4 py-2 text-xs font-semibold text-brand-red-light">Delete Selected</button>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($placements as $item)
                <div class="glass-card overflow-hidden rounded-2xl p-3">
                    <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" class="h-40 w-full rounded-xl object-cover">
                    <div class="mt-3 flex items-center justify-between text-xs">
                        <label class="inline-flex items-center gap-2 text-slate-300">
                            <input type="checkbox" name="ids[]" value="{{ $item->id }}">
                            <span>{{ $item->person_name ?: ($item->title ?: 'Placement #' . $item->id) }}</span>
                        </label>
                    </div>
                </div>
            @empty
                <div class="glass-card col-span-full rounded-2xl p-8 text-center text-sm text-slate-400">No placement images uploaded yet.</div>
            @endforelse
        </div>
    </form>
@endsection

@extends('layouts.admin')

@section('title', 'Central Media Library')
@section('page_title', 'Central Media & Asset Library')
@section('page_subtitle', 'Upload images and documents, copy asset URLs, and manage files')

@section('content')
    <div class="glass-card rounded-2xl p-6">
        <h2 class="font-display text-base font-bold text-white">Upload New Media Assets</h2>
        <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 flex flex-wrap items-center gap-3">
            @csrf
            <input type="file" name="files[]" multiple required class="admin-input max-w-md text-xs">
            <button type="submit" class="btn-brand rounded-xl px-5 py-2.5 text-xs font-semibold">Upload Files</button>
        </form>
    </div>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($files as $file)
            <div class="glass-card rounded-2xl p-3">
                @if (str_starts_with((string) $file->mime_type, 'image/'))
                    <img src="{{ asset($file->path) }}" alt="{{ $file->original_name }}" class="h-40 w-full rounded-xl object-cover">
                @else
                    <div class="flex h-40 items-center justify-center rounded-xl bg-white/5 font-mono text-xs text-slate-400">{{ $file->mime_type ?: 'FILE' }}</div>
                @endif
                <p class="mt-3 truncate text-xs font-semibold text-white">{{ $file->original_name }}</p>
                <p class="text-[11px] text-slate-400">{{ number_format($file->size / 1024, 1) }} KB</p>
                <div class="mt-3 flex items-center justify-between gap-2">
                    <button type="button" onclick="navigator.clipboard.writeText('{{ asset($file->path) }}')" class="btn-ghost-dark rounded-lg px-2.5 py-1 text-[11px]">Copy URL</button>
                    <form action="{{ route('admin.media.destroy', $file) }}" method="POST" onsubmit="return confirm('Delete file?')">@csrf @method('DELETE')
                        <button type="submit" class="rounded-lg border border-brand-red/30 bg-brand-red/10 px-2.5 py-1 text-[11px] text-brand-red-light">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="glass-card col-span-full rounded-2xl p-8 text-center text-sm text-slate-400">Uploaded Media Files (0)</div>
        @endforelse
    </div>
@endsection

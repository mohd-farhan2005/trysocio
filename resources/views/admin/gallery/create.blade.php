@extends('layouts.admin')

@section('title', 'Upload Gallery Photo')
@section('page_title', 'Upload Gallery Photo')

@section('content')
    <div class="mb-5"><a href="{{ route('admin.gallery.index') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">&larr; Back to Gallery</a></div>

    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="glass-card max-w-3xl rounded-2xl p-6 space-y-4">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="admin-label">Title *</label><input type="text" name="title" required class="admin-input"></div>
            <div>
                <label class="admin-label">Category</label>
                <select name="category_id" class="admin-input">
                    <option value="">Uncategorized</option>
                    @foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Branch</label>
                <select name="branch_id" class="admin-input">
                    <option value="">All Branches</option>
                    @foreach ($branches as $b)<option value="{{ $b->id }}">{{ $b->city }}</option>@endforeach
                </select>
            </div>
            <div><label class="admin-label">Display Order</label><input type="number" name="display_order" value="0" class="admin-input"></div>
            <div class="sm:col-span-2"><label class="admin-label">Image File *</label><input type="file" name="image" required accept="image/*" class="admin-input text-xs"></div>
            <div class="sm:col-span-2"><label class="admin-label">Description</label><textarea name="description" rows="2" class="admin-input"></textarea></div>
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-200"><input type="checkbox" name="is_featured_home" value="1"> Feature on Homepage</label>
        <button type="submit" class="btn-brand rounded-xl px-6 py-3 text-xs font-semibold">Upload &amp; Publish Image</button>
    </form>
@endsection

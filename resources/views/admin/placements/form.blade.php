@extends('layouts.admin')

@section('title', 'Add Placement Images')
@section('page_title', 'Add Placement / Showcase Details')

@section('content')
    <div class="mb-5"><a href="{{ route('admin.placements.index') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">&larr; Back to Placements</a></div>

    <form action="{{ route('admin.placements.store') }}" method="POST" enctype="multipart/form-data" class="glass-card max-w-3xl rounded-2xl p-6 space-y-4">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="admin-label">Title</label><input type="text" name="title" class="admin-input"></div>
            <div><label class="admin-label">Candidate / Client Name</label><input type="text" name="person_name" class="admin-input"></div>
            <div><label class="admin-label">Company / Agency</label><input type="text" name="company_name" class="admin-input"></div>
            <div><label class="admin-label">Role</label><input type="text" name="role" class="admin-input"></div>
            <div><label class="admin-label">Display Order</label><input type="number" name="display_order" value="0" class="admin-input"></div>
            <div><label class="admin-label">Images *</label><input type="file" name="images[]" multiple required accept="image/*" class="admin-input text-xs"></div>
        </div>
        <div class="flex gap-6 text-sm text-slate-200">
            <label class="flex items-center gap-2"><input type="checkbox" name="is_featured_home" value="1" checked> Featured Home</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" checked> Active</label>
        </div>
        <button type="submit" class="btn-brand rounded-xl px-6 py-3 text-xs font-semibold">Upload Placement(s)</button>
    </form>
@endsection

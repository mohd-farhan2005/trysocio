@extends('layouts.admin')

@section('title', $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial')
@section('page_title', $testimonial->exists ? 'Edit Testimonial' : 'Add New Testimonial')

@section('content')
    <div class="mb-5"><a href="{{ route('admin.testimonials.index') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">&larr; Back to List</a></div>

    <form action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data" class="glass-card max-w-3xl rounded-2xl p-6 space-y-4">
        @csrf
        @if ($testimonial->exists) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="admin-label">Client / Student Name *</label><input type="text" name="client_name" value="{{ old('client_name', $testimonial->client_name) }}" required class="admin-input"></div>
            <div><label class="admin-label">Service / Course</label><input type="text" name="program_name" value="{{ old('program_name', $testimonial->program_name) }}" class="admin-input"></div>
            <div><label class="admin-label">Location / Company</label><input type="text" name="role_company" value="{{ old('role_company', $testimonial->role_company) }}" class="admin-input"></div>
            <div>
                <label class="admin-label">Rating</label>
                <select name="rating" class="admin-input">
                    @for ($r = 5; $r >= 1; $r--)
                        <option value="{{ $r }}" @selected(old('rating', $testimonial->rating) == $r)>{{ $r }} Stars</option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="admin-label">Branch</label>
                <select name="branch_id" class="admin-input">
                    <option value="">All Branches</option>
                    @foreach ($branches as $b)<option value="{{ $b->id }}" @selected(old('branch_id', $testimonial->branch_id) == $b->id)>{{ $b->city }}</option>@endforeach
                </select>
            </div>
            <div><label class="admin-label">Display Order</label><input type="number" name="display_order" value="{{ old('display_order', $testimonial->display_order) }}" class="admin-input"></div>
            <div class="sm:col-span-2"><label class="admin-label">Photo</label><input type="file" name="photo" accept="image/*" class="admin-input text-xs"></div>
            <div class="sm:col-span-2"><label class="admin-label">Testimonial Quote *</label><textarea name="content" rows="4" required class="admin-input">{{ old('content', $testimonial->content) }}</textarea></div>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-200"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->is_active))> Active</label>
        <button type="submit" class="btn-brand rounded-xl px-6 py-3 text-xs font-semibold">Save Testimonial</button>
    </form>
@endsection

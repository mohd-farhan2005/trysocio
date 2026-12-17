@extends('layouts.admin')

@section('title', $member->exists ? 'Edit Team Member' : 'Add Team Member')
@section('page_title', $member->exists ? 'Edit: ' . $member->name : 'Add Team / Faculty Member')

@section('content')
    <div class="mb-5"><a href="{{ route('admin.faculty.index') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">&larr; Back to List</a></div>

    <form action="{{ $member->exists ? route('admin.faculty.update', $member) : route('admin.faculty.store') }}" method="POST" enctype="multipart/form-data" class="glass-card max-w-4xl rounded-2xl p-6 space-y-4">
        @csrf
        @if ($member->exists) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="admin-label">Name *</label><input type="text" name="name" value="{{ old('name', $member->name) }}" required class="admin-input"></div>
            <div><label class="admin-label">Designation / Role *</label><input type="text" name="designation" value="{{ old('designation', $member->designation) }}" required class="admin-input"></div>
            <div><label class="admin-label">Qualification</label><input type="text" name="qualification" value="{{ old('qualification', $member->qualification) }}" class="admin-input"></div>
            <div><label class="admin-label">Experience</label><input type="text" name="experience" value="{{ old('experience', $member->experience) }}" class="admin-input"></div>
            <div><label class="admin-label">Email</label><input type="email" name="email" value="{{ old('email', $member->email) }}" class="admin-input"></div>
            <div><label class="admin-label">Phone</label><input type="text" name="phone" value="{{ old('phone', $member->phone) }}" class="admin-input"></div>
            <div><label class="admin-label">LinkedIn URL</label><input type="url" name="linkedin_url" value="{{ old('linkedin_url', $member->linkedin_url) }}" class="admin-input"></div>
            <div>
                <label class="admin-label">Branch / Office</label>
                <select name="branch_id" class="admin-input">
                    <option value="">All Offices</option>
                    @foreach ($branches as $b)<option value="{{ $b->id }}" @selected(old('branch_id', $member->branch_id) == $b->id)>{{ $b->city }}</option>@endforeach
                </select>
            </div>
            <div><label class="admin-label">Display Order</label><input type="number" name="display_order" value="{{ old('display_order', $member->display_order) }}" class="admin-input"></div>
            <div>
                <label class="admin-label">Photo (Team Card Image)</label>
                @if ($member->photo)
                    <div class="mb-2 flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.03] p-2.5">
                        <img src="{{ asset($member->photo) }}" alt="{{ $member->name }}" class="h-12 w-12 rounded-xl object-cover">
                        <label class="inline-flex items-center gap-2 text-xs text-brand-red-light">
                            <input type="checkbox" name="remove_photo" value="1"> Remove current photo
                        </label>
                    </div>
                @endif
                <input type="file" name="photo" accept="image/*" class="admin-input text-xs">
            </div>
            <div class="sm:col-span-2"><label class="admin-label">Bio</label><textarea name="bio" rows="3" class="admin-input">{{ old('bio', $member->bio) }}</textarea></div>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-200"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $member->is_active))> Active</label>
        <button type="submit" class="btn-brand rounded-xl px-6 py-3 text-xs font-semibold">Save Profile</button>
    </form>
@endsection

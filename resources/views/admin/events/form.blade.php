@extends('layouts.admin')

@section('title', $event->exists ? 'Edit Event' : 'Create Event')
@section('page_title', $event->exists ? 'Edit Event: ' . $event->title : 'Create Event / Workshop')

@section('content')
    <div class="mb-5"><a href="{{ route('admin.events.index') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">&larr; Back to Events</a></div>

    <form action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="glass-card max-w-3xl rounded-2xl p-6 space-y-4">
        @csrf
        @if ($event->exists) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2"><label class="admin-label">Event Title *</label><input type="text" name="title" value="{{ old('title', $event->title) }}" required class="admin-input"></div>
            <div><label class="admin-label">Category</label><input type="text" name="category" value="{{ old('category', $event->category) }}" class="admin-input"></div>
            <div>
                <label class="admin-label">Branch</label>
                <select name="branch_id" class="admin-input">
                    <option value="">All Branches</option>
                    @foreach ($branches as $b)<option value="{{ $b->id }}" @selected(old('branch_id', $event->branch_id) == $b->id)>{{ $b->city }}</option>@endforeach
                </select>
            </div>
            <div><label class="admin-label">Event Date</label><input type="date" name="event_date" value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}" class="admin-input"></div>
            <div><label class="admin-label">Event Time</label><input type="text" name="event_time" value="{{ old('event_time', $event->event_time) }}" class="admin-input"></div>
            <div class="sm:col-span-2"><label class="admin-label">Location</label><input type="text" name="location" value="{{ old('location', $event->location) }}" class="admin-input"></div>
            <div class="sm:col-span-2"><label class="admin-label">Short Description</label><textarea name="short_description" rows="2" class="admin-input">{{ old('short_description', $event->short_description) }}</textarea></div>
            <div class="sm:col-span-2"><label class="admin-label">Full Description</label><textarea name="full_description" rows="4" class="admin-input">{{ old('full_description', $event->full_description) }}</textarea></div>
            <div class="sm:col-span-2"><label class="admin-label">Event Image</label><input type="file" name="image" accept="image/*" class="admin-input text-xs"></div>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-200"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $event->is_active))> Active / Published</label>
        <button type="submit" class="btn-brand rounded-xl px-6 py-3 text-xs font-semibold">Save Event</button>
    </form>
@endsection

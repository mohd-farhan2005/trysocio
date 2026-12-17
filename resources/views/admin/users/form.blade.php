@extends('layouts.admin')

@section('title', $user->exists ? 'Edit Staff User' : 'Add Staff User')
@section('page_title', $user->exists ? 'Edit Staff: ' . $user->name : 'Create Admin / Staff Account')

@section('content')
    <div class="mb-5"><a href="{{ route('admin.users.index') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">&larr; Back to List</a></div>

    <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" enctype="multipart/form-data" class="glass-card max-w-3xl rounded-2xl p-6 space-y-4">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="admin-label">Full Name *</label><input type="text" name="name" value="{{ old('name', $user->name) }}" required class="admin-input"></div>
            <div><label class="admin-label">Email Address *</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required class="admin-input"></div>
            <div><label class="admin-label">Password {{ $user->exists ? '(leave blank to keep)' : '*' }}</label><input type="password" name="password" {{ $user->exists ? '' : 'required' }} class="admin-input"></div>
            <div><label class="admin-label">Phone</label><input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="admin-input"></div>
            <div>
                <label class="admin-label">Role *</label>
                <select name="role" class="admin-input">
                    @foreach ($roles as $r)<option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ $r }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="admin-label">Assigned Branch</label>
                <select name="branch_id" class="admin-input">
                    <option value="">All Offices</option>
                    @foreach ($branches as $b)<option value="{{ $b->id }}" @selected(old('branch_id', $user->branch_id) == $b->id)>{{ $b->city }}</option>@endforeach
                </select>
            </div>
            <div class="sm:col-span-2"><label class="admin-label">Avatar</label><input type="file" name="avatar" accept="image/*" class="admin-input text-xs"></div>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-200"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active))> Active Account</label>
        <button type="submit" class="btn-brand rounded-xl px-6 py-3 text-xs font-semibold">{{ $user->exists ? 'Update Staff Account' : 'Create Staff Account' }}</button>
    </form>
@endsection

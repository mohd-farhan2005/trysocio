@extends('layouts.admin')

@section('title', 'Services & Courses')
@section('page_title', 'Services & Course Programs')
@section('page_subtitle', 'Manage digital marketing services, web engineering offerings, and training courses')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap gap-2.5">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title..." class="admin-input w-52">
            <select name="category_id" class="admin-input w-48">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">Filter</button>
            <a href="{{ route('admin.programs.index') }}" class="btn-ghost-dark rounded-xl px-3 py-2 text-xs font-semibold">Reset</a>
        </form>
        <div class="flex gap-2">
            <a href="{{ route('admin.categories.index', ['type' => 'service']) }}" class="btn-ghost-dark rounded-xl px-4 py-2.5 text-xs font-semibold">Categories</a>
            <a href="{{ route('admin.programs.create') }}" class="btn-brand rounded-xl px-5 py-2.5 text-xs font-semibold">+ Add New Service / Course</a>
        </div>
    </div>

    <div class="mt-6 glass-card overflow-hidden rounded-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-400">
                        <th class="px-5 py-3.5">Title</th>
                        <th class="px-5 py-3.5">Category &amp; Level</th>
                        <th class="px-5 py-3.5">Duration</th>
                        <th class="px-5 py-3.5">Offices</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach ($programs as $prog)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-white">{{ $prog->title }}</p>
                                <p class="font-mono text-xs text-slate-400">{{ $prog->slug }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $prog->category?->name ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $prog->duration ?: '—' }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">
                                {{ collect($prog->branch_ids ?? [])->map(fn($id) => $branchesMap[$id] ?? null)->filter()->implode(', ') ?: 'All' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.programs.toggle', $prog) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $prog->is_active ? 'border-emerald-400/35 bg-emerald-500/15 text-emerald-200' : 'border-slate-600 bg-white/5 text-slate-400' }}">
                                        {{ $prog->is_active ? 'Published' : 'Draft' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('admin.programs.edit', $prog) }}" class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-white">Edit</a>
                                    <form action="{{ route('admin.programs.destroy', $prog) }}" method="POST" onsubmit="return confirm('Delete this service/course?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-brand-red/30 bg-brand-red/10 px-3 py-1.5 text-xs font-medium text-brand-red-light">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($programs->hasPages())<div class="border-t border-white/10 px-5 py-4">{{ $programs->links() }}</div>@endif
    </div>
@endsection

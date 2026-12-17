@extends('layouts.admin')

@section('title', 'Branch Management')
@section('page_title', 'Branch & Office Management')
@section('page_subtitle', 'Manage agency offices, addresses, facilities, and SEO settings')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <form method="GET" class="flex flex-wrap gap-2.5">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search branch or city..." class="admin-input w-56">
            <select name="status" class="admin-input w-36">
                <option value="">All Status</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
            <button type="submit" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">Filter</button>
            <a href="{{ route('admin.branches.index') }}" class="btn-ghost-dark rounded-xl px-3 py-2 text-xs font-semibold">Reset</a>
        </form>
        <a href="{{ route('admin.branches.create') }}" class="btn-brand rounded-xl px-5 py-2.5 text-xs font-semibold">+ Add New Branch</a>
    </div>

    <div class="mt-6 glass-card overflow-hidden rounded-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-400">
                        <th class="px-5 py-3.5">Branch Name &amp; City</th>
                        <th class="px-5 py-3.5">Dynamic URL (Slug)</th>
                        <th class="px-5 py-3.5">Contact Info</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach ($branches as $branch)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-white">{{ $branch->name }} @if($branch->is_hq)<span class="ml-1 rounded bg-brand-red/20 px-1.5 py-0.5 font-mono text-[10px] text-brand-red-light">HQ</span>@endif</p>
                                <p class="text-xs text-slate-400">{{ $branch->city }}</p>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-brand-blue-light">/locations/{{ $branch->slug }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">
                                <span class="block">{{ $branch->phone ?: '—' }}</span>
                                <span class="text-slate-400">{{ $branch->email ?: '—' }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.branches.toggle', $branch) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="rounded-full border px-2.5 py-0.5 text-xs font-medium {{ $branch->is_active ? 'border-emerald-400/35 bg-emerald-500/15 text-emerald-200' : 'border-slate-600 bg-white/5 text-slate-400' }}">
                                        {{ $branch->is_active ? 'Published' : 'Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('admin.branches.edit', $branch) }}" class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-white hover:bg-brand-blue/25">Edit</a>
                                    <form action="{{ route('admin.branches.destroy', $branch) }}" method="POST" onsubmit="return confirm('Delete branch?')">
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
        @if ($branches->hasPages())<div class="border-t border-white/10 px-5 py-4">{{ $branches->links() }}</div>@endif
    </div>
@endsection

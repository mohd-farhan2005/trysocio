@extends('layouts.admin')

@section('title', 'Faculty & Team Directory')
@section('page_title', 'Team & Faculty Directory')
@section('page_subtitle', 'Manage agency professionals and academy instructors')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.faculty.create') }}" class="btn-brand rounded-xl px-5 py-2.5 text-xs font-semibold">+ Add Team / Faculty</a>
    </div>

    <div class="mt-6 glass-card overflow-hidden rounded-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-400">
                        <th class="px-5 py-3.5">Member</th>
                        <th class="px-5 py-3.5">Designation &amp; Qualification</th>
                        <th class="px-5 py-3.5">Branch</th>
                        <th class="px-5 py-3.5">Order</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach ($members as $m)
                        <tr>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($m->photo)
                                        <img src="{{ asset($m->photo) }}" alt="{{ $m->name }}" class="h-10 w-10 rounded-xl border border-white/15 object-cover">
                                    @else
                                        <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 font-display text-xs font-bold text-slate-300">
                                            {{ strtoupper(substr($m->name, 0, 2)) }}
                                        </span>
                                    @endif
                                    <span class="font-semibold text-white">{{ $m->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $m->designation }} @if($m->qualification)<span class="text-slate-500">&bull; {{ $m->qualification }}</span>@endif</td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $m->branch?->city ?? 'All' }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-400">{{ $m->display_order }}</td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.faculty.toggle', $m) }}" method="POST">@csrf
                                    <button class="rounded-full border px-2.5 py-0.5 text-xs {{ $m->is_active ? 'border-emerald-400/35 bg-emerald-500/15 text-emerald-200' : 'border-slate-600 text-slate-400' }}">{{ $m->is_active ? 'Active' : 'Inactive' }}</button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('admin.faculty.edit', $m) }}" class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-white">Edit</a>
                                    <form action="{{ route('admin.faculty.destroy', $m) }}" method="POST" onsubmit="return confirm('Delete member?')">@csrf @method('DELETE')
                                        <button class="rounded-lg border border-brand-red/30 bg-brand-red/10 px-3 py-1.5 text-xs text-brand-red-light">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($members->hasPages())<div class="border-t border-white/10 px-5 py-4">{{ $members->links() }}</div>@endif
    </div>
@endsection

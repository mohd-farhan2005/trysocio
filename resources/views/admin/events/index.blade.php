@extends('layouts.admin')

@section('title', 'Events & Workshops')
@section('page_title', 'Events & Workshops')
@section('page_subtitle', 'Manage agency events, seminars, and digital marketing workshops')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.events.create') }}" class="btn-brand rounded-xl px-5 py-2.5 text-xs font-semibold">+ Add Event</a>
    </div>

    <div class="mt-6 glass-card overflow-hidden rounded-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-400">
                        <th class="px-5 py-3.5">Event Title</th>
                        <th class="px-5 py-3.5">Date &amp; Time</th>
                        <th class="px-5 py-3.5">Location &amp; Branch</th>
                        <th class="px-5 py-3.5">Category</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach ($events as $ev)
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-white">{{ $ev->title }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $ev->event_date?->format('d M Y') }} {{ $ev->event_time }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $ev->location ?: ($ev->branch?->city ?? '—') }}</td>
                            <td class="px-5 py-3.5 text-xs text-brand-blue-light">{{ $ev->category ?: 'General' }}</td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.events.toggle', $ev) }}" method="POST">@csrf
                                    <button class="rounded-full border px-2.5 py-0.5 text-xs {{ $ev->is_active ? 'border-emerald-400/35 bg-emerald-500/15 text-emerald-200' : 'border-slate-600 text-slate-400' }}">{{ $ev->is_active ? 'Published' : 'Draft' }}</button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('admin.events.edit', $ev) }}" class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-white">Edit</a>
                                    <form action="{{ route('admin.events.destroy', $ev) }}" method="POST" onsubmit="return confirm('Delete event?')">@csrf @method('DELETE')
                                        <button class="rounded-lg border border-brand-red/30 bg-brand-red/10 px-3 py-1.5 text-xs text-brand-red-light">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($events->hasPages())<div class="border-t border-white/10 px-5 py-4">{{ $events->links() }}</div>@endif
    </div>
@endsection

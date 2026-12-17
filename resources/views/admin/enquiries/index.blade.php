@extends('layouts.admin')

@section('title', 'Enquiries & Leads')
@section('page_title', 'Enquiries & Lead Management')
@section('page_subtitle', 'Track incoming consultation requests, filter by office/service, and export CSV')

@section('content')
    <div class="glass-card rounded-2xl p-5">
        <form method="GET" action="{{ route('admin.enquiries.index') }}" class="grid gap-3 md:grid-cols-5">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, phone..." class="admin-input">
            <select name="status" class="admin-input">
                <option value="">All Statuses</option>
                @foreach ($statuses as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <select name="location" class="admin-input">
                <option value="">All Offices</option>
                @foreach ($branches as $b)
                    <option value="{{ $b->city }}" @selected(request('location') === $b->city)>{{ $b->city }}</option>
                @endforeach
            </select>
            <select name="service" class="admin-input">
                <option value="">All Services</option>
                @foreach ($programs as $p)
                    <option value="{{ $p->title }}" @selected(request('service') === $p->title)>{{ $p->title }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="btn-brand flex-1 rounded-xl px-4 py-2 text-xs font-semibold">Filter</button>
                <a href="{{ route('admin.enquiries.index') }}" class="btn-ghost-dark rounded-xl px-3 py-2 text-xs font-semibold">Reset</a>
                <a href="{{ route('admin.enquiries.export', request()->only('status')) }}" class="btn-ghost-dark rounded-xl px-3 py-2 text-xs font-semibold text-emerald-300">CSV</a>
            </div>
        </form>
    </div>

    <div class="mt-6 glass-card overflow-hidden rounded-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-400">
                        <th class="px-5 py-3.5">Date</th>
                        <th class="px-5 py-3.5">Applicant Name</th>
                        <th class="px-5 py-3.5">Contact Info</th>
                        <th class="px-5 py-3.5">Service</th>
                        <th class="px-5 py-3.5">Office</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Assigned To</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse ($enquiries as $enq)
                        <tr class="hover:bg-white/[0.02]">
                            <td class="px-5 py-3.5 text-xs text-slate-400">{{ $enq->created_at?->format('d M Y, H:i') }}</td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-white">{{ $enq->name }}</p>
                                @if ($enq->company)<p class="text-xs text-slate-400">{{ $enq->company }}</p>@endif
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">
                                <span class="block">{{ $enq->email }}</span>
                                <span class="text-brand-blue-light">{{ $enq->phone }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $enq->service ?: '—' }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $enq->location ?: '—' }}</td>
                            <td class="px-5 py-3.5">
                                <span class="rounded-full border border-white/15 bg-white/5 px-2.5 py-0.5 font-mono text-[11px] uppercase text-brand-blue-light">{{ $enq->status }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $enq->assignee?->name ?? 'Unassigned' }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.enquiries.show', $enq) }}" class="rounded-lg border border-brand-blue-light/30 bg-brand-blue/15 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-blue/35">Details</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-10 text-center text-sm text-slate-400">No matching enquiries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($enquiries->hasPages())
            <div class="border-t border-white/10 px-5 py-4">{{ $enquiries->links() }}</div>
        @endif
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Dashboard Overview')
@section('page_title', 'Dashboard Overview')
@section('page_subtitle', 'Real-time agency operations, leads pipeline, and CMS overview')

@section('content')
    <!-- KPI Grid -->
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="glass-card rounded-2xl p-5">
            <p class="font-mono text-[11px] uppercase tracking-wider text-brand-red-light">New / Total Enquiries</p>
            <p class="mt-2 font-display text-3xl font-bold text-white">{{ $stats['enquiries_new'] }} <span class="text-base font-normal text-slate-400">/ {{ $stats['enquiries_total'] }}</span></p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="font-mono text-[11px] uppercase tracking-wider text-brand-blue-light">Active Branches</p>
            <p class="mt-2 font-display text-3xl font-bold text-white">{{ $stats['branches_active'] }}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="font-mono text-[11px] uppercase tracking-wider text-brand-blue-light">Services &amp; Courses</p>
            <p class="mt-2 font-display text-3xl font-bold text-white">{{ $stats['programs_active'] }}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="font-mono text-[11px] uppercase tracking-wider text-brand-red-light">Team / Blogs / Reviews</p>
            <p class="mt-2 font-display text-3xl font-bold text-white">{{ $stats['faculty_count'] }} <span class="text-sm font-normal text-slate-400">&bull; {{ $stats['blogs_published'] }} blogs &bull; {{ $stats['testimonials_count'] }} reviews</span></p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-6 glass-card rounded-2xl p-5">
        <p class="font-mono text-xs uppercase tracking-wider text-slate-400">Quick Actions</p>
        <div class="mt-3 flex flex-wrap gap-2.5">
            <a href="{{ route('admin.branches.create') }}" class="btn-brand rounded-xl px-4 py-2 text-xs font-semibold">+ Add New Branch</a>
            <a href="{{ route('admin.programs.create') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">+ Add Service / Course</a>
            <a href="{{ route('admin.media.index') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">Upload Image</a>
            <a href="{{ route('admin.enquiries.export') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">Export Enquiries CSV</a>
            <a href="{{ route('admin.settings.index') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">Global Settings</a>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-12">
        <!-- Recent Enquiries -->
        <div class="glass-card rounded-2xl p-6 xl:col-span-7">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-lg font-bold text-white">Recent Enquiries</h2>
                <a href="{{ route('admin.enquiries.index') }}" class="text-xs font-semibold text-brand-blue-light hover:underline">View All Enquiries &rarr;</a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/10 text-xs uppercase tracking-wider text-slate-400">
                            <th class="py-2.5 pr-3">Applicant</th>
                            <th class="py-2.5 pr-3">Service &amp; Office</th>
                            <th class="py-2.5 pr-3">Status</th>
                            <th class="py-2.5 pr-3">Submitted</th>
                            <th class="py-2.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse ($recentEnquiries as $enq)
                            <tr>
                                <td class="py-3 pr-3">
                                    <p class="font-semibold text-white">{{ $enq->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $enq->phone }}</p>
                                </td>
                                <td class="py-3 pr-3 text-xs text-slate-300">
                                    <span class="block">{{ $enq->service ?: 'General Consultation' }}</span>
                                    <span class="text-slate-500">{{ $enq->location ?: '—' }}</span>
                                </td>
                                <td class="py-3 pr-3">
                                    <span class="rounded-full border border-white/15 bg-white/5 px-2.5 py-0.5 font-mono text-[11px] uppercase text-brand-blue-light">{{ $enq->status }}</span>
                                </td>
                                <td class="py-3 pr-3 text-xs text-slate-400">{{ $enq->created_at?->diffForHumans() }}</td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('admin.enquiries.show', $enq) }}" class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-1 text-xs font-medium text-white hover:bg-brand-blue/25">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-xs text-slate-500">No enquiries recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Active Branches & Services -->
        <div class="space-y-6 xl:col-span-5">
            <div class="glass-card rounded-2xl p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-lg font-bold text-white">Active Campuses / Offices</h2>
                    <a href="{{ route('admin.branches.create') }}" class="text-xs font-semibold text-brand-blue-light">+ Add Branch</a>
                </div>
                <div class="mt-4 space-y-2.5">
                    @foreach ($activeBranches as $b)
                        <div class="flex items-center justify-between rounded-xl border border-white/10 bg-white/[0.03] px-4 py-2.5">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $b->name }}</p>
                                <p class="text-xs text-slate-400">{{ $b->city }} &bull; {{ $b->phone }}</p>
                            </div>
                            <a href="{{ route('admin.branches.edit', $b) }}" class="text-xs font-medium text-brand-blue-light hover:underline">Edit</a>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="glass-card rounded-2xl p-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-lg font-bold text-white">Recent Activity Logs</h2>
                    <a href="{{ route('admin.activity-logs.index') }}" class="text-xs font-semibold text-brand-red-light">View All &rarr;</a>
                </div>
                <div class="mt-4 space-y-2.5">
                    @foreach ($recentLogs as $log)
                        <div class="rounded-xl border border-white/5 bg-white/[0.02] px-3.5 py-2 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-[10px] text-brand-blue-light">{{ $log->action }} &bull; {{ $log->module }}</span>
                                <span class="text-slate-500">{{ $log->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="mt-1 text-slate-300">{{ $log->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Activity Logs')
@section('page_title', 'System Activity & Security Audit Logs')
@section('page_subtitle', 'Chronological trail of logins, exports, and administrative edits')

@section('content')
    <div class="glass-card rounded-2xl p-5">
        <form method="GET" class="flex flex-wrap gap-2.5">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search staff or description..." class="admin-input w-64">
            <select name="module" class="admin-input w-48">
                <option value="">All Modules</option>
                @foreach ($modules as $mod)<option value="{{ $mod }}" @selected(request('module') === $mod)>{{ $mod }}</option>@endforeach
            </select>
            <button type="submit" class="btn-brand rounded-xl px-4 py-2 text-xs font-semibold">Filter</button>
            <a href="{{ route('admin.activity-logs.index') }}" class="btn-ghost-dark rounded-xl px-3 py-2 text-xs font-semibold">Reset</a>
        </form>
    </div>

    <div class="mt-6 glass-card overflow-hidden rounded-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-400">
                        <th class="px-5 py-3.5">Timestamp</th>
                        <th class="px-5 py-3.5">Staff / User</th>
                        <th class="px-5 py-3.5">Action</th>
                        <th class="px-5 py-3.5">Module</th>
                        <th class="px-5 py-3.5">Description</th>
                        <th class="px-5 py-3.5">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach ($logs as $log)
                        <tr>
                            <td class="px-5 py-3.5 text-xs text-slate-400">{{ $log->created_at?->format('d M Y, H:i:s') }}</td>
                            <td class="px-5 py-3.5 font-semibold text-white">{{ $log->user_name }}</td>
                            <td class="px-5 py-3.5 font-mono text-xs text-brand-red-light">{{ $log->action }}</td>
                            <td class="px-5 py-3.5 font-mono text-xs text-brand-blue-light">{{ $log->module }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $log->description }}</td>
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-500">{{ $log->ip_address ?: '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())<div class="border-t border-white/10 px-5 py-4">{{ $logs->links() }}</div>@endif
    </div>
@endsection

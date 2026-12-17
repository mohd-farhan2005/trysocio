@extends('layouts.admin')

@section('title', 'Staff & Users')
@section('page_title', 'Admin & Staff User Accounts')
@section('page_subtitle', 'Manage staff accounts, roles, assigned offices, and access status')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.users.create') }}" class="btn-brand rounded-xl px-5 py-2.5 text-xs font-semibold">+ Add Staff User</a>
    </div>

    <div class="mt-6 glass-card overflow-hidden rounded-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-400">
                        <th class="px-5 py-3.5">User</th>
                        <th class="px-5 py-3.5">Role</th>
                        <th class="px-5 py-3.5">Assigned Branch</th>
                        <th class="px-5 py-3.5">Phone</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach ($users as $u)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-white">{{ $u->name }}</p>
                                <p class="text-xs text-slate-400">{{ $u->email }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-brand-blue-light">{{ $u->role }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $u->branch?->city ?? 'All Offices' }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $u->phone ?: '—' }}</td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.users.toggle', $u) }}" method="POST">@csrf
                                    <button class="rounded-full border px-2.5 py-0.5 text-xs {{ $u->is_active ? 'border-emerald-400/35 bg-emerald-500/15 text-emerald-200' : 'border-slate-600 text-slate-400' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('admin.users.edit', $u) }}" class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-white">Edit</a>
                                    @if ($u->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Delete staff account?')">@csrf @method('DELETE')
                                            <button class="rounded-lg border border-brand-red/30 bg-brand-red/10 px-3 py-1.5 text-xs text-brand-red-light">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())<div class="border-t border-white/10 px-5 py-4">{{ $users->links() }}</div>@endif
    </div>
@endsection

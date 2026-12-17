@extends('layouts.admin')

@section('title', 'Navigation Menus')
@section('page_title', 'Website Navigation Menu Manager')
@section('page_subtitle', 'Add, toggle, and organize header and footer navigation links')

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="glass-card rounded-2xl p-6 lg:col-span-4">
            <h2 class="font-display text-base font-bold text-white">Add Menu Link</h2>
            <form action="{{ route('admin.menus.store') }}" method="POST" class="mt-4 space-y-3">
                @csrf
                <div><label class="admin-label">Menu Label *</label><input type="text" name="title" required class="admin-input"></div>
                <div><label class="admin-label">URL Destination *</label><input type="text" name="url" required placeholder="/services" class="admin-input"></div>
                <div>
                    <label class="admin-label">Location</label>
                    <select name="location" class="admin-input"><option value="header">Header</option><option value="footer">Footer</option></select>
                </div>
                <div>
                    <label class="admin-label">Parent Item (optional)</label>
                    <select name="parent_id" class="admin-input">
                        <option value="">Top-Level Item</option>
                        @foreach ($parentOptions as $po)<option value="{{ $po->id }}">{{ $po->title }}</option>@endforeach
                    </select>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div><label class="admin-label">Order</label><input type="number" name="display_order" value="0" class="admin-input"></div>
                    <div><label class="admin-label">Target</label><select name="target" class="admin-input"><option value="_self">Same Tab</option><option value="_blank">New Tab</option></select></div>
                </div>
                <button type="submit" class="btn-brand w-full rounded-xl px-5 py-2.5 text-xs font-semibold">Add Menu Item</button>
            </form>
        </div>

        <div class="glass-card overflow-hidden rounded-2xl lg:col-span-8">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-400">
                        <th class="px-5 py-3.5">Order</th>
                        <th class="px-5 py-3.5">Menu Label</th>
                        <th class="px-5 py-3.5">URL Destination</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach ($menus as $m)
                        <tr>
                            <td class="px-5 py-3.5 text-xs text-slate-400">{{ $m->display_order }}</td>
                            <td class="px-5 py-3.5 font-semibold text-white">{{ $m->title }} <span class="ml-1 text-[10px] uppercase text-slate-500">({{ $m->location }})</span></td>
                            <td class="px-5 py-3.5 font-mono text-xs text-brand-blue-light">{{ $m->url }}</td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.menus.toggle', $m) }}" method="POST">@csrf
                                    <button class="rounded-full border px-2.5 py-0.5 text-xs {{ $m->is_active ? 'border-emerald-400/35 bg-emerald-500/15 text-emerald-200' : 'border-slate-600 text-slate-400' }}">{{ $m->is_active ? 'Active' : 'Hidden' }}</button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <form action="{{ route('admin.menus.destroy', $m) }}" method="POST" onsubmit="return confirm('Delete link?')">@csrf @method('DELETE')
                                    <button class="rounded-lg border border-brand-red/30 bg-brand-red/10 px-3 py-1.5 text-xs text-brand-red-light">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

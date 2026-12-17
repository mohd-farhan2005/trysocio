@extends('layouts.admin')

@section('title', 'Testimonials')
@section('page_title', 'Client & Student Testimonials')
@section('page_subtitle', 'Manage client success stories and student reviews')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.testimonials.create') }}" class="btn-brand rounded-xl px-5 py-2.5 text-xs font-semibold">+ Add Testimonial</a>
    </div>

    <div class="mt-6 glass-card overflow-hidden rounded-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-400">
                        <th class="px-5 py-3.5">Client / Student</th>
                        <th class="px-5 py-3.5">Service / Location</th>
                        <th class="px-5 py-3.5">Rating</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach ($testimonials as $t)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-white">{{ $t->client_name }}</p>
                                <p class="max-w-md truncate text-xs text-slate-400">{{ $t->content }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-300">{{ $t->role_company ?: ($t->program_name ?: '—') }}</td>
                            <td class="px-5 py-3.5 text-xs text-amber-300">{{ str_repeat('★', $t->rating) }}</td>
                            <td class="px-5 py-3.5">
                                <form action="{{ route('admin.testimonials.toggle', $t) }}" method="POST">@csrf
                                    <button class="rounded-full border px-2.5 py-0.5 text-xs {{ $t->is_active ? 'border-emerald-400/35 bg-emerald-500/15 text-emerald-200' : 'border-slate-600 text-slate-400' }}">{{ $t->is_active ? 'Published' : 'Hidden' }}</button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex gap-2">
                                    <a href="{{ route('admin.testimonials.edit', $t) }}" class="rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-white">Edit</a>
                                    <form action="{{ route('admin.testimonials.destroy', $t) }}" method="POST" onsubmit="return confirm('Delete testimonial?')">@csrf @method('DELETE')
                                        <button class="rounded-lg border border-brand-red/30 bg-brand-red/10 px-3 py-1.5 text-xs text-brand-red-light">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($testimonials->hasPages())<div class="border-t border-white/10 px-5 py-4">{{ $testimonials->links() }}</div>@endif
    </div>
@endsection

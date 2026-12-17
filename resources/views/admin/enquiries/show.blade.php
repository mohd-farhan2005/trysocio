@extends('layouts.admin')

@section('title', 'Enquiry #' . $enquiry->id)
@section('page_title', 'Enquiry #' . $enquiry->id . ' — ' . $enquiry->name)
@section('page_subtitle', 'Lead profile, internal counselor notes, and status pipeline')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.enquiries.index') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">&larr; Back to Enquiries</a>
        <div class="flex flex-wrap gap-2">
            <a href="tel:{{ $enquiry->phone }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">Call Client</a>
            <a href="https://wa.me/{{ preg_replace('/\D+/', '', $enquiry->phone) }}" target="_blank" rel="noopener" class="rounded-xl border border-emerald-400/35 bg-emerald-500/15 px-4 py-2 text-xs font-semibold text-emerald-200">WhatsApp</a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
            <div class="glass-card rounded-2xl p-6">
                <h2 class="font-display text-lg font-bold text-white">Applicant Profile</h2>
                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-slate-400">Name</dt><dd class="font-semibold text-white">{{ $enquiry->name }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Email</dt><dd class="text-slate-200">{{ $enquiry->email }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Phone</dt><dd class="text-brand-blue-light">{{ $enquiry->phone }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Company</dt><dd class="text-slate-200">{{ $enquiry->company ?: '—' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Service</dt><dd class="text-slate-200">{{ $enquiry->service ?: '—' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Preferred Office</dt><dd class="text-slate-200">{{ $enquiry->location ?: '—' }}</dd></div>
                </dl>
                @if ($enquiry->message)
                    <div class="mt-5 rounded-xl border border-white/10 bg-white/[0.03] p-4 text-sm text-slate-300">
                        <p class="mb-1 text-xs font-semibold text-slate-400">Message</p>
                        {{ $enquiry->message }}
                    </div>
                @endif
            </div>

            <div class="glass-card rounded-2xl p-6">
                <h2 class="font-display text-lg font-bold text-white">Counselor Notes &amp; Activity</h2>
                <form action="{{ route('admin.enquiries.notes', $enquiry) }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <textarea name="note" rows="3" required placeholder="Add follow-up notes, call summary, or proposal details..." class="admin-input"></textarea>
                    <button type="submit" class="btn-brand rounded-xl px-5 py-2.5 text-xs font-semibold">Save Internal Note</button>
                </form>

                <div class="mt-6 space-y-3">
                    @forelse ($enquiry->notes as $note)
                        <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4 text-sm">
                            <div class="flex items-center justify-between text-xs text-slate-400">
                                <span class="font-semibold text-brand-blue-light">{{ $note->author_name }}</span>
                                <span>{{ $note->created_at?->format('d M Y, H:i') }}</span>
                            </div>
                            <p class="mt-2 text-slate-200">{{ $note->note }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">No internal notes recorded yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-5">
            <div class="glass-card rounded-2xl p-6">
                <h2 class="font-display text-lg font-bold text-white">Lead Pipeline Status</h2>
                <form action="{{ route('admin.enquiries.status', $enquiry) }}" method="POST" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="admin-label">Status</label>
                        <select name="status" class="admin-input">
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}" @selected($enquiry->status === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="admin-label">Assigned To Staff</label>
                        <select name="assigned_to" class="admin-input">
                            <option value="">Unassigned</option>
                            @foreach ($staffUsers as $u)
                                <option value="{{ $u->id }}" @selected($enquiry->assigned_to === $u->id)>{{ $u->name }} ({{ $u->role }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-brand w-full rounded-xl px-5 py-3 text-xs font-semibold">Update Status &amp; Assignment</button>
                </form>
            </div>

            <div class="glass-card rounded-2xl border-brand-red/30 p-6">
                <h2 class="font-display text-base font-bold text-brand-red-light">Danger Zone</h2>
                <p class="mt-1 text-xs text-slate-400">Permanently remove this enquiry record and its internal notes.</p>
                <form action="{{ route('admin.enquiries.destroy', $enquiry) }}" method="POST" class="mt-4" onsubmit="return confirm('Delete this enquiry permanently?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="rounded-xl border border-brand-red/40 bg-brand-red/15 px-4 py-2.5 text-xs font-semibold text-brand-red-light hover:bg-brand-red/30">Delete Enquiry Record</button>
                </form>
            </div>
        </div>
    </div>
@endsection

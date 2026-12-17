@props([
    'heading' => 'Get In Touch For A Free Consultation',
    'subheading' => 'We can create a digital sales strategy for your business that is bound to drive results.',
    'defaultService' => '',
    'sourcePage' => 'website',
])

<div class="glass-card relative overflow-hidden rounded-3xl p-6 sm:p-8 lg:p-10">
    <div class="pointer-events-none absolute -right-24 -top-24 h-64 w-64 rounded-full bg-brand-blue/25 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-brand-red/18 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10">
        <span class="inline-flex items-center gap-2 rounded-full border border-brand-blue-light/30 bg-brand-blue/15 px-3 py-1 font-mono text-xs text-brand-blue-light">
            Get In Touch With Us
        </span>
        <h3 class="mt-4 font-display text-2xl font-bold text-white sm:text-3xl">{{ $heading }}</h3>
        <p class="mt-2 text-sm text-slate-300">{{ $subheading }}</p>

        @if (session('inquiry_success'))
            <div class="mt-4 rounded-xl border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                {{ session('inquiry_success') }}
            </div>
        @endif

        <form action="{{ route('inquiries.store') }}" method="POST" data-inquiry-form class="mt-6 space-y-4">
            @csrf
            <input type="hidden" name="source_page" value="{{ $sourcePage }}">

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-medium text-slate-300">Name *</label>
                    <input type="text" name="name" required placeholder="Name"
                        class="w-full rounded-xl border border-white/10 bg-white/[0.04] px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition focus:border-brand-blue-light focus:bg-white/[0.07]">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-medium text-slate-300">Phone No *</label>
                    <input type="text" name="phone" required placeholder="Phone No"
                        class="w-full rounded-xl border border-white/10 bg-white/[0.04] px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition focus:border-brand-blue-light focus:bg-white/[0.07]">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-medium text-slate-300">Email *</label>
                    <input type="email" name="email" required placeholder="Email"
                        class="w-full rounded-xl border border-white/10 bg-white/[0.04] px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition focus:border-brand-blue-light focus:bg-white/[0.07]">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-medium text-slate-300">Service</label>
                    <select name="service"
                        class="w-full rounded-xl border border-white/10 bg-[#0b1021] px-4 py-3 text-sm text-white outline-none transition focus:border-brand-blue-light">
                        <option value="">Select Service</option>
                        @foreach (config('trysocio.services') as $srv)
                            <option value="{{ $srv['short_title'] }}" @selected($defaultService === $srv['short_title'])>{{ $srv['short_title'] }}</option>
                        @endforeach
                        <option value="Digital Marketing Training">Digital Marketing Training</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn-brand w-full rounded-xl px-6 py-3.5 text-sm font-semibold tracking-wide">
                Send Now
            </button>

            <div data-form-feedback class="hidden"></div>
        </form>
    </div>
</div>

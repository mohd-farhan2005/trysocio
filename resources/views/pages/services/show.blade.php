@extends('layouts.app')

@section('title', $service['short_title'] . ' - Trysocio')

@section('content')
    <section class="relative pt-16 pb-14 sm:pt-24">
        <div class="pointer-events-none absolute left-1/2 top-0 -z-10 h-[420px] w-[760px] -translate-x-1/2 rounded-full bg-gradient-to-tr from-brand-blue/30 via-[#4b72c2]/15 to-brand-red/20 blur-[110px]" data-parallax="0.14" aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7" data-reveal="left">
                    <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 text-xs font-medium text-slate-400 transition hover:text-brand-blue-light">
                        &larr; All Services / {{ $service['category'] }}
                    </a>
                    <h1 class="mt-5 font-display text-4xl font-bold leading-tight text-white sm:text-5xl">
                        <span class="text-brand-gradient">{{ $service['title'] }}</span>
                    </h1>
                    <p class="mt-5 text-base leading-relaxed text-slate-300 sm:text-lg">
                        {{ $service['hero_lead'] }}
                    </p>

                    <div class="mt-8 grid gap-3 sm:grid-cols-2" data-stagger="65">
                        @foreach ($service['highlights'] as $highlight)
                            <div data-reveal="scale" class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3 transition hover:border-brand-blue-light/35">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-red/20 text-brand-red-light">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/></svg>
                                </span>
                                <span class="text-sm font-medium text-slate-200">{{ $highlight }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="stage-3d lg:col-span-5" data-reveal="right">
                    <div data-scroll-3d="right">
                        <x-proposal-form
                            :heading="'Get Free ' . $service['short_title'] . ' Proposal'"
                            :defaultService="$service['short_title']"
                            :sourcePage="'service:' . $service['slug']"
                        />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl" data-reveal="up">
                <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-blue-light">What Is Included</p>
                <h2 class="mt-3 font-display text-3xl font-bold text-white">{{ $service['capabilities_title'] }}</h2>
                <p class="mt-3 text-base text-slate-300">{{ $service['capabilities_intro'] }}</p>
            </div>

            <div class="stage-3d mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3" data-stagger="80">
                @foreach ($service['capabilities'] as $idx => $cap)
                    <div data-reveal="scale">
                        <div data-scroll-3d="{{ $idx % 3 === 0 ? 'left' : ($idx % 3 === 1 ? 'tilt' : 'right') }}" data-tilt-3d class="glass-card glass-card-hover spotlight-card h-full rounded-2xl p-6">
                            <h3 class="font-display text-lg font-bold text-white">{{ $cap['name'] }}</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-300">{{ $cap['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-12">
        <div class="stage-3d mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" data-reveal="up">
            <div data-scroll-3d="tilt" class="glass-card spotlight-card grid gap-8 rounded-3xl p-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7">
                    <h2 class="font-display text-2xl font-bold text-white">{{ $service['extra_title'] }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $service['extra_body'] }}</p>
                </div>
                <div class="lg:col-span-5">
                    <p class="font-mono text-xs uppercase tracking-wider text-brand-red-light">Industries We Serve</p>
                    <div class="mt-3 flex flex-wrap gap-2" data-stagger="50">
                        @foreach ($service['industries'] as $industry)
                            <span data-reveal="scale" class="rounded-lg border border-white/10 bg-white/[0.04] px-3 py-1.5 text-xs font-medium text-slate-200">{{ $industry }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-2xl font-bold text-white" data-reveal="up">Related Services</h2>
            <div class="stage-3d mt-6 grid gap-6 md:grid-cols-3" data-stagger="90">
                @foreach ($related as $idx => $item)
                    <div data-reveal="scale">
                        <a href="{{ route('services.show', $item['slug']) }}" data-scroll-3d="{{ $idx === 1 ? 'tilt' : ($idx === 0 ? 'left' : 'right') }}" data-tilt-3d class="glass-card glass-card-hover spotlight-card block h-full rounded-2xl p-6">
                            <h3 class="font-display text-lg font-bold text-white">{{ $item['short_title'] }}</h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-400">{{ $item['summary'] }}</p>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

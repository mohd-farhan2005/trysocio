@extends('layouts.app')

@section('title', $location['city'] . ' - Digital Marketing Agency - Trysocio')

@section('content')
    <section class="relative pt-16 pb-14 sm:pt-24">
        <div class="pointer-events-none absolute left-1/2 top-0 -z-10 h-[420px] w-[760px] -translate-x-1/2 rounded-full bg-gradient-to-tr from-brand-blue/30 via-[#4b72c2]/15 to-brand-red/20 blur-[110px]" data-parallax="0.14" aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7" data-reveal="left">
                    <span class="inline-flex rounded-full border border-brand-red/30 bg-brand-red/15 px-3.5 py-1 font-mono text-xs text-brand-red-light">
                        {{ $location['badge'] }}
                    </span>
                    <h1 class="mt-5 font-display text-4xl font-bold text-white sm:text-5xl">
                        <span class="text-brand-gradient">{{ $location['title'] }}</span>
                    </h1>
                    <p class="mt-5 text-base leading-relaxed text-slate-300">{{ $location['lead'] }}</p>

                    <div class="mt-7 grid gap-3 sm:grid-cols-2" data-stagger="65">
                        @foreach ($location['highlights'] as $item)
                            <div data-reveal="scale" class="rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm font-medium text-slate-200 transition hover:border-brand-blue-light/35">
                                &#10003; {{ $item }}
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8 glass-card spotlight-card rounded-2xl p-6" data-reveal="up">
                        <p class="font-mono text-xs uppercase tracking-wider text-brand-blue-light">Office Address &amp; Direct Line</p>
                        <p class="mt-2 text-sm text-white">{{ $location['address'] }}</p>
                        <p class="mt-2 font-mono text-sm text-brand-red-light">{{ $location['phone'] }}</p>
                    </div>
                </div>

                <div class="stage-3d lg:col-span-5" data-reveal="right">
                    <div data-scroll-3d="right">
                        <x-proposal-form
                            :heading="'Get Free Marketing Proposal in ' . $location['city']"
                            :sourcePage="'location:' . $location['slug']"
                        />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="stage-3d grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-7" data-reveal="left">
                    <div data-scroll-3d="left" data-tilt-3d class="glass-card spotlight-card h-full rounded-3xl p-8">
                        <h2 class="font-display text-2xl font-bold text-white">Why Choose Trysocio in {{ $location['city'] }}</h2>
                        <div class="mt-4 space-y-4 text-sm leading-relaxed text-slate-300">
                            @foreach ($location['body'] as $para)
                                <p>{{ $para }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5" data-reveal="right">
                    <div data-scroll-3d="right" data-tilt-3d class="glass-card spotlight-card h-full rounded-3xl p-8">
                        <h2 class="font-display text-xl font-bold text-white">Services in {{ $location['city'] }}</h2>
                        <ul class="mt-5 space-y-3" data-stagger="60">
                            @foreach ($location['services_list'] as $srv)
                                <li data-reveal="up" class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm text-slate-200">
                                    <span class="h-2 w-2 rounded-full bg-brand-red"></span>
                                    {{ $srv }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

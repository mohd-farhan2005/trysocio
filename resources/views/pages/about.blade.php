@extends('layouts.app')

@section('title', 'About Us - Digital Marketing Company in Kochi, Kerala - Trysocio')

@section('content')
    <section class="relative pt-16 pb-14 sm:pt-24">
        <div class="pointer-events-none absolute left-1/2 top-0 -z-10 h-[420px] w-[760px] -translate-x-1/2 rounded-full bg-gradient-to-tr from-brand-blue/30 via-[#4b72c2]/15 to-brand-red/20 blur-[110px]" data-parallax="0.14" aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7" data-reveal="left">
                    <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-red-light">Your Search Ends Here</p>
                    <h1 class="mt-4 font-display text-4xl font-bold text-white sm:text-5xl">
                        <span class="text-brand-gradient">{{ $about['hero_title'] }}</span>
                    </h1>
                    <p class="mt-4 text-lg text-brand-blue-light">{{ $about['hero_subtitle'] }}</p>
                    <p class="mt-6 text-base leading-relaxed text-slate-300">{{ $about['lead'] }}</p>
                </div>
                <div class="stage-3d lg:col-span-5" data-reveal="right">
                    <div data-scroll-3d="right" data-tilt-3d class="group relative overflow-hidden rounded-3xl border border-white/10 shadow-2xl">
                        <img src="{{ asset('images/about-strategy.jpg') }}" alt="Trysocio Strategy Team" data-parallax-img class="h-72 w-full object-cover transition duration-700 group-hover:scale-105 sm:h-80">
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#050812]/75 via-transparent to-transparent"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="stage-3d grid gap-8 lg:grid-cols-2">
                <div data-reveal="left">
                    <div data-scroll-3d="left" data-tilt-3d class="glass-card spotlight-card h-full rounded-3xl p-8">
                        <p class="font-mono text-xs uppercase tracking-wider text-brand-blue-light">Welcome to Agency</p>
                        <h2 class="mt-3 font-display text-2xl font-bold text-white">Everything you need to boost sales of your products is here</h2>
                        <div class="mt-5 space-y-4 text-sm leading-relaxed text-slate-300">
                            @foreach ($about['paragraphs'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="space-y-6" data-stagger="100">
                    <div data-reveal="right">
                        <div data-scroll-3d="right" data-tilt-3d class="glass-card spotlight-card rounded-3xl p-8">
                            <p class="font-mono text-xs uppercase tracking-wider text-brand-red-light">A Little More of Us</p>
                            <h2 class="mt-2 font-display text-2xl font-bold text-white">{{ $about['consistency_title'] }}</h2>
                            <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $about['consistency_body'] }}</p>
                        </div>
                    </div>
                    <div data-reveal="right">
                        <div data-scroll-3d="right" data-tilt-3d class="glass-card spotlight-card rounded-3xl p-8">
                            <h2 class="font-display text-2xl font-bold text-white">{{ $about['expect_title'] }}</h2>
                            <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $about['expect_body'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3-Point Theory -->
    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl" data-reveal="up">
                <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-blue-light">Running Through Success</p>
                <h2 class="mt-3 font-display text-3xl font-bold text-white">Look at our 3 point theory</h2>
            </div>

            <div class="stage-3d mt-10 grid gap-6 md:grid-cols-3" data-stagger="100">
                @foreach ($theory as $idx => $item)
                    <div data-reveal="up">
                        <div data-scroll-3d="{{ $idx === 1 ? 'tilt' : ($idx === 0 ? 'left' : 'right') }}" data-tilt-3d class="glass-card glass-card-hover spotlight-card h-full rounded-3xl p-7">
                            <span class="font-mono text-sm font-bold text-brand-red-light">{{ $item['step'] }}</span>
                            <h3 class="mt-3 font-display text-xl font-bold text-white">{{ $item['title'] }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $item['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Growth Pillars -->
    <section class="py-16">
        <div class="stage-3d mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" data-reveal="up">
            <div data-scroll-3d="tilt" class="glass-card spotlight-card rounded-3xl p-8 sm:p-10">
                <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">How Can We Help You Grow?</h2>
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-stagger="80">
                    @foreach ($pillars as $pillar)
                        <div data-tilt-3d class="rounded-2xl border border-white/10 bg-white/[0.03] p-5 transition hover:border-brand-blue-light/35" data-reveal="scale">
                            <h3 class="font-display text-base font-bold text-brand-blue-light">{{ $pillar['title'] }}</h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-300">{{ $pillar['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="stage-3d mx-auto max-w-4xl px-4 sm:px-6 lg:px-8" data-reveal="up">
            <div data-scroll-3d="tilt">
                <x-proposal-form sourcePage="about" />
            </div>
        </div>
    </section>
@endsection

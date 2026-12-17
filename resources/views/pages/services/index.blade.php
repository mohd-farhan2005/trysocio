@extends('layouts.app')

@section('title', 'Digital Marketing & Web Services - Trysocio')

@section('content')
    <section class="relative pt-16 pb-12 sm:pt-24">
        <div class="pointer-events-none absolute left-1/2 top-0 -z-10 h-[420px] w-[760px] -translate-x-1/2 rounded-full bg-gradient-to-tr from-brand-blue/30 via-[#4b72c2]/15 to-brand-red/20 blur-[110px]" data-parallax="0.14" aria-hidden="true"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-7" data-reveal="left">
                <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-red-light">Explore Our Capabilities</p>
                <h1 class="mt-4 font-display text-4xl font-bold text-white sm:text-5xl">
                    <span class="text-brand-gradient">Digital Marketing, Web Engineering &amp; Brand Design</span>
                </h1>
                <p class="mt-4 max-w-2xl text-base text-slate-300">
                    From search rankings and paid acquisition to custom websites, mobile apps, CRM software, and visual identity—every service engineered to convert clicks into measurable revenue.
                </p>
            </div>
            <div class="stage-3d lg:col-span-5" data-reveal="right">
                <div data-scroll-3d="right" data-tilt-3d class="group relative overflow-hidden rounded-3xl border border-white/10 shadow-2xl">
                    <img src="{{ asset('images/services-showcase.jpg') }}" alt="Digital Marketing & Web Engineering Showcase" data-parallax-img class="h-64 w-full object-cover transition duration-700 group-hover:scale-105 sm:h-72">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#050812]/70 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-8">
        <div class="mx-auto max-w-7xl space-y-16 px-4 sm:px-6 lg:px-8">
            @foreach ($groupedServices as $category => $items)
                <div>
                    <div class="mb-6 flex items-center justify-between border-b border-white/10 pb-4" data-reveal="up">
                        <h2 class="font-display text-2xl font-bold text-white">{{ $category }}</h2>
                        <span class="font-mono text-xs text-slate-400">{{ count($items) }} Services</span>
                    </div>

                    <div class="stage-3d grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-stagger="85">
                        @foreach ($items as $idx => $service)
                            <div data-reveal="scale">
                                <a href="{{ route('services.show', $service['slug']) }}"
                                   data-scroll-3d="{{ $idx % 3 === 0 ? 'left' : ($idx % 3 === 1 ? 'tilt' : 'right') }}"
                                   data-tilt-3d
                                   class="glass-card glass-card-hover spotlight-card group flex h-full flex-col justify-between rounded-3xl p-7">
                                    <div>
                                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-brand-blue-light/30 bg-gradient-to-br from-brand-blue/30 to-brand-red/15 text-brand-blue-light">
                                            <x-service-icon :name="$service['icon']" class="h-6 w-6" />
                                        </span>
                                        <h3 class="mt-5 font-display text-xl font-bold text-white transition group-hover:text-brand-blue-light">
                                            {{ $service['short_title'] }}
                                        </h3>
                                        <p class="mt-2.5 text-sm leading-relaxed text-slate-300">{{ $service['summary'] }}</p>
                                    </div>
                                    <span class="mt-6 inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-brand-blue-light group-hover:text-brand-red-light">
                                        Explore Service &rarr;
                                    </span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="py-16">
        <div class="stage-3d mx-auto max-w-4xl px-4 sm:px-6 lg:px-8" data-reveal="up">
            <div data-scroll-3d="tilt">
                <x-proposal-form sourcePage="services-index" />
            </div>
        </div>
    </section>
@endsection

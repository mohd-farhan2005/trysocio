@extends('layouts.app')

@section('title', 'Contact Us - Digital Marketing Company in Kochi, Kerala - Trysocio')

@section('content')
    <section class="relative pt-16 pb-20 sm:pt-24">
        <div class="pointer-events-none absolute left-1/2 top-0 -z-10 h-[420px] w-[760px] -translate-x-1/2 rounded-full bg-gradient-to-tr from-brand-blue/30 via-[#4b72c2]/15 to-brand-red/20 blur-[110px]" data-parallax="0.14" aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl" data-reveal="up">
                <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-red-light">Start Growing Today</p>
                <h1 class="mt-4 font-display text-4xl font-bold text-white sm:text-5xl">
                    <span class="text-brand-gradient">Let’s Talk About Your Growth</span>
                </h1>
                <p class="mt-4 text-base text-slate-300">
                    We’d love to talk to you about your business, your history with marketing, and where you’d like to go with it. Send us your details and we’ll call you back for a free consultation.
                </p>
            </div>

            <div class="stage-3d mt-12 grid gap-10 lg:grid-cols-12">
                <div class="space-y-4 lg:col-span-5" data-stagger="85">
                    @foreach ($locations as $slug => $loc)
                        <div data-reveal="left">
                            <a href="{{ route('locations.show', $slug) }}" data-scroll-3d="left" data-tilt-3d class="glass-card glass-card-hover spotlight-card block rounded-2xl p-6">
                                <span class="font-mono text-[11px] uppercase tracking-wider text-brand-red-light">{{ $loc['badge'] }}</span>
                                <h2 class="mt-1 font-display text-xl font-bold text-white">{{ $loc['city'] }}</h2>
                                <p class="mt-2 text-sm text-slate-300">{{ $loc['address'] }}</p>
                                <p class="mt-3 font-mono text-sm text-brand-blue-light">{{ $loc['phone'] }}</p>
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="stage-3d lg:col-span-7" data-reveal="right">
                    <div data-scroll-3d="right">
                        <x-proposal-form sourcePage="contact" />
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

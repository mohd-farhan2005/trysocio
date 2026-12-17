@extends('layouts.app')

@section('title', 'Our Team - Digital Marketing Company in Kochi, Kerala - Trysocio')

@section('content')
    <section class="relative pt-16 pb-12 sm:pt-24">
        <div class="pointer-events-none absolute left-1/2 top-0 -z-10 h-[420px] w-[760px] -translate-x-1/2 rounded-full bg-gradient-to-tr from-brand-blue/30 via-[#4b72c2]/15 to-brand-red/20 blur-[110px]" data-parallax="0.14" aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" data-reveal="up">
            <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-red-light">Our Professionals</p>
            <h1 class="mt-4 font-display text-4xl font-bold text-white sm:text-5xl">
                <span class="text-brand-gradient">Our Efficient Team Members</span>
            </h1>
            <p class="mt-4 max-w-2xl text-base text-slate-300">
                We take pride in providing all-round digital marketing solutions for your business. Join hands with us to witness our passion take form as your growth.
            </p>
        </div>
    </section>

    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="stage-3d grid gap-6 sm:grid-cols-2 lg:grid-cols-4" data-stagger="70">
                @foreach ($team as $idx => $member)
                    <div data-reveal="scale">
                        <div data-scroll-3d="{{ $idx % 2 === 0 ? 'left' : 'right' }}" data-tilt-3d class="glass-card glass-card-hover spotlight-card h-full rounded-3xl p-6 text-center">
                            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-brand-blue via-[#5b83d6] to-brand-red p-[1.5px] shadow-lg shadow-brand-blue/25">
                                @if (!empty($member['photo']))
                                    <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" class="h-full w-full rounded-[22px] object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center rounded-[22px] bg-[#080c1a] font-display text-xl font-bold text-white">
                                        {{ $member['initials'] }}
                                    </div>
                                @endif
                            </div>
                            <h2 class="mt-5 font-display text-lg font-bold text-white">{{ $member['name'] }}</h2>
                            <p class="mt-1 text-xs font-medium text-brand-blue-light">{{ $member['role'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="stage-3d mx-auto max-w-4xl px-4 sm:px-6 lg:px-8" data-reveal="up">
            <div data-scroll-3d="tilt">
                <x-proposal-form heading="Let’s Start Talking" sourcePage="team" />
            </div>
        </div>
    </section>
@endsection

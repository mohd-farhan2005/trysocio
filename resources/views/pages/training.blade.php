@extends('layouts.app')

@section('title', 'Digital Marketing Training - Trysocio Digital Academy')

@section('content')
    <section class="relative pt-16 pb-14 sm:pt-24">
        <div class="pointer-events-none absolute left-1/2 top-0 -z-10 h-[420px] w-[760px] -translate-x-1/2 rounded-full bg-gradient-to-tr from-brand-blue/30 via-[#4b72c2]/15 to-brand-red/20 blur-[110px]" data-parallax="0.14" aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7" data-reveal="left">
                    <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-red-light">{{ $academy['eyebrow'] }}</p>
                    <h1 class="mt-4 font-display text-4xl font-bold text-white sm:text-5xl">
                        <span class="text-brand-gradient">{{ $academy['title'] }}</span>
                    </h1>
                    <p class="mt-5 text-base leading-relaxed text-slate-300">{{ $academy['lead'] }}</p>

                    <div class="mt-8 grid gap-3 sm:grid-cols-2" data-stagger="65">
                        @foreach ($academy['highlights'] as $item)
                            <div data-reveal="scale" class="rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3 text-sm font-medium text-slate-200 transition hover:border-brand-blue-light/35">
                                &#10003; {{ $item }}
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ $brand['academy_url'] }}" target="_blank" rel="noopener" class="btn-brand rounded-xl px-6 py-3.5 text-sm font-semibold">
                            Visit Trysocio Digital Academy ↗
                        </a>
                        <a href="#course-inquiry" class="btn-ghost-dark rounded-xl px-6 py-3.5 text-sm font-semibold">
                            Unlock Course Details
                        </a>
                    </div>
                </div>

                <div class="stage-3d lg:col-span-5" data-reveal="right">
                    <div data-scroll-3d="right" data-tilt-3d class="glass-card spotlight-card overflow-hidden rounded-3xl p-6 sm:p-7">
                        <div class="group relative mb-6 overflow-hidden rounded-2xl border border-white/10">
                            <img src="{{ asset('images/academy-studio.jpg') }}" alt="Trysocio Digital Academy Training Studio" data-parallax-img class="h-48 w-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#050812]/80 via-transparent to-transparent"></div>
                        </div>
                        <h2 class="font-display text-xl font-bold text-white">Learn Directly From a Working Agency</h2>
                        <div class="mt-5 grid gap-4">
                            @foreach ($academy['features'] as $feature)
                                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                                    <h3 class="font-display text-sm font-bold text-brand-blue-light">{{ $feature['title'] }}</h3>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-300">{{ $feature['desc'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal="up">
                <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-blue-light">Curriculum</p>
                <h2 class="mt-3 font-display text-3xl font-bold text-white">Trysocio's Digital Marketing Syllabus</h2>
            </div>

            <div class="stage-3d mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-stagger="80">
                @foreach ($academy['syllabus'] as $idx => $mod)
                    <div data-reveal="scale">
                        <div data-scroll-3d="{{ $idx % 3 === 0 ? 'left' : ($idx % 3 === 1 ? 'tilt' : 'right') }}" data-tilt-3d class="glass-card glass-card-hover spotlight-card h-full rounded-3xl p-6">
                            <h3 class="font-display text-lg font-bold text-white">{{ $mod['module'] }}</h3>
                            <ul class="mt-4 space-y-2 text-sm text-slate-300">
                                @foreach ($mod['topics'] as $topic)
                                    <li class="flex items-center gap-2">
                                        <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
                                        {{ $topic }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-2xl font-bold text-white" data-reveal="up">Student Stories</h2>
            <div class="stage-3d mt-8 grid gap-6 md:grid-cols-3" data-stagger="90">
                @foreach ($academy['reviews'] as $idx => $review)
                    <div data-reveal="up">
                        <blockquote data-scroll-3d="{{ $idx === 1 ? 'tilt' : ($idx === 0 ? 'left' : 'right') }}" data-tilt-3d class="glass-card glass-card-hover spotlight-card h-full rounded-3xl p-6">
                            <p class="text-sm leading-relaxed text-slate-300">&ldquo;{{ $review['quote'] }}&rdquo;</p>
                            <footer class="mt-5 font-display text-sm font-bold text-brand-blue-light">{{ $review['author'] }}</footer>
                        </blockquote>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="course-inquiry" class="py-16">
        <div class="stage-3d mx-auto max-w-4xl px-4 sm:px-6 lg:px-8" data-reveal="up">
            <div data-scroll-3d="tilt">
                <x-proposal-form
                    heading="Unlock Digital Marketing Course Details"
                    subheading="Apply for offline classes in Kannur & Cochin or live online interactive cohorts."
                    defaultService="Digital Marketing Training"
                    sourcePage="training"
                />
            </div>
        </div>
    </section>
@endsection

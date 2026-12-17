@extends('layouts.app')

@section('title', 'Home - Digital Marketing Company in Kochi, Kerala - Trysocio')

@section('content')
    <!-- Modern 3D Spatial Hero -->
    <section class="relative pt-10 pb-24 sm:pt-16 sm:pb-32 lg:pt-20">
        <div class="pointer-events-none absolute left-1/2 top-0 -z-10 h-[560px] w-[960px] -translate-x-1/2 rounded-full bg-gradient-to-tr from-brand-blue/35 via-[#4b72c2]/15 to-brand-red/22 blur-[120px]" data-parallax="0.14" aria-hidden="true"></div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-14 lg:grid-cols-12">
                <div class="lg:col-span-6">
                    <div class="inline-flex items-center gap-2.5 rounded-full border border-white/15 bg-white/[0.04] px-4 py-1.5 text-xs font-medium text-brand-blue-light backdrop-blur-md">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-red opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-brand-red"></span>
                        </span>
                        {{ $brand['tagline'] }}
                    </div>

                    <h1 class="mt-6 font-display text-4xl font-bold leading-[1.04] tracking-tight text-white sm:text-6xl lg:text-[4.25rem]">
                        <span class="text-brand-gradient">{{ $brand['headline'] }}</span>
                    </h1>

                    <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        {{ $brand['subheadline'] }}
                    </p>

                    <div class="mt-9 flex flex-wrap items-center gap-4">
                        <a href="#consultation" class="btn-brand inline-flex items-center gap-2.5 rounded-full px-7 py-4 text-sm font-semibold">
                            Contact
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg>
                        </a>
                        <a href="#services" class="btn-ghost-dark inline-flex items-center gap-2 rounded-full px-7 py-4 text-sm font-semibold">
                            Services
                        </a>
                    </div>
                </div>

                <!-- Seamless Floating 3D Sculpture Centerpiece -->
                <div class="stage-3d lg:col-span-6">
                    <div data-scroll-3d="hero" data-tilt-3d class="relative mx-auto max-w-lg">
                        <div class="pointer-events-none absolute inset-4 -z-10 rounded-full bg-gradient-to-tr from-brand-blue/40 via-[#5c84d6]/20 to-brand-red/30 blur-3xl"></div>

                        <div class="hero-3d-levitate">
                            <img src="{{ asset('images/hero-3d.png') }}" alt="Trysocio 3D Digital Marketing Growth" class="mx-auto w-full max-w-[540px] object-contain drop-shadow-[0_35px_70px_rgba(0,0,0,0.9)]">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Continuous Services Marquee -->
    <div class="marquee-wrapper overflow-hidden border-y border-white/10 bg-white/[0.02] py-4 backdrop-blur-sm">
        <div class="marquee-track items-center gap-8 text-xs font-medium uppercase tracking-[0.22em] text-slate-300">
            @for ($loopIdx = 0; $loopIdx < 2; $loopIdx++)
                @foreach ($allServices as $tickerService)
                    <span class="inline-flex items-center gap-3 whitespace-nowrap">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
                        {{ $tickerService['short_title'] }}
                    </span>
                @endforeach
            @endfor
        </div>
    </div>

    <!-- Services 3D Sticky Stacking Deck Section -->
    <section id="services" class="relative py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
                <!-- Left Sticky Editorial Controller -->
                <div class="lg:sticky lg:top-28 lg:col-span-5" data-reveal="left">
                    <span class="font-mono text-xs uppercase tracking-[0.22em] text-brand-red-light">{{ $brand['explore_eyebrow'] }}</span>

                    <h2 class="mt-4 font-display text-3xl font-bold leading-tight text-white sm:text-4xl lg:text-[2.65rem]">
                        {{ $brand['explore_heading'] }}
                    </h2>

                    <!-- Live Stack Deck Progress Indicator -->
                    <div class="mt-8 flex items-center gap-4">
                        <span data-stack-counter class="font-mono text-2xl font-bold text-brand-blue-light">01 / 06</span>
                        <div class="h-[1px] flex-1 bg-gradient-to-r from-brand-blue/60 via-brand-red/50 to-transparent"></div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach ($featuredServices as $idx => $pillService)
                            <a href="#service-stack-{{ $idx + 1 }}" data-stack-pill class="rounded-full border border-white/10 px-3 py-1.5 font-mono text-[11px] text-slate-400 transition hover:border-brand-blue-light/50 hover:text-white">
                                {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }} &bull; {{ \Illuminate\Support\Str::before($pillService['short_title'], ' (') }}
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('services.index') }}" class="btn-ghost-dark inline-flex items-center gap-2 rounded-full px-6 py-3 text-sm font-semibold">
                            Services &rarr;
                        </a>
                    </div>
                </div>

                <!-- Right 3D Sticky Stacking Card Deck -->
                <div class="stack-deck-3d lg:col-span-7" data-stack-deck>
                    <div class="space-y-8 pb-10">
                        @foreach ($featuredServices as $idx => $service)
                            <div id="service-stack-{{ $idx + 1 }}"
                                 data-stack-card
                                 style="--stack-index: {{ $idx }};"
                                 class="stack-card spotlight-card group rounded-[2rem] p-7 sm:p-10">
                                <div class="flex items-start justify-between gap-4">
                                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-blue/35 to-brand-red/20 text-brand-blue-light transition duration-300 group-hover:scale-105">
                                        <x-service-icon :name="$service['icon']" class="h-7 w-7" />
                                    </span>
                                    <span class="font-display text-4xl font-bold text-white/10 sm:text-5xl">
                                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>

                                <h3 class="mt-6 font-display text-2xl font-bold text-white transition group-hover:text-brand-blue-light sm:text-3xl">
                                    {{ $service['short_title'] }}
                                </h3>

                                <p class="mt-4 text-base leading-relaxed text-slate-300">
                                    {{ $service['summary'] }}
                                </p>

                                <div class="mt-7 flex items-center justify-between pt-2">
                                    <a href="{{ route('services.show', $service['slug']) }}" class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-brand-blue-light transition hover:text-brand-red-light">
                                        Read More
                                        <svg class="h-4 w-4 transition-transform group-hover:translate-x-1.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/></svg>
                                    </a>
                                    <span class="h-[2px] w-16 rounded-full bg-gradient-to-r from-brand-blue to-brand-red opacity-70"></span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Open 3D Spatial Showcase for Additional Services (Zero Outer Box) -->
            <div class="stage-3d mt-24 grid items-center gap-12 lg:grid-cols-12">
                <div data-scroll-3d="left" data-tilt-3d class="relative overflow-hidden rounded-[2rem] shadow-[0_30px_80px_-20px_rgba(0,0,0,0.9)] lg:col-span-6">
                    <img src="{{ asset('images/services-showcase.jpg') }}" alt="Web Services and Digital Marketing" loading="lazy" data-parallax-img class="h-64 w-full object-cover sm:h-72">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-tr from-[#050812]/70 via-transparent to-transparent"></div>
                </div>
                <div class="lg:col-span-6" data-reveal="right">
                    <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-blue-light">Digital Marketing &amp; Web Services</p>
                    <div class="editorial-rule mt-3 w-24"></div>
                    <div class="mt-6 flex flex-wrap gap-2.5">
                        @foreach ($otherServices as $extra)
                            <a href="{{ route('services.show', $extra['slug']) }}" class="rounded-full bg-white/[0.04] px-4 py-2 text-xs font-medium text-slate-200 backdrop-blur-md transition hover:-translate-y-0.5 hover:bg-brand-blue/25 hover:text-white">
                                {{ $extra['short_title'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Open Editorial About The Agency (Zero Boxes) -->
    <section class="py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-14 lg:grid-cols-12">
                <div class="lg:col-span-6" data-reveal="left">
                    <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-blue-light">{{ $about['eyebrow'] }}</p>
                    <h2 class="mt-3 font-display text-3xl font-bold text-white sm:text-4xl">
                        {{ $about['title'] }}
                    </h2>
                    <div class="editorial-rule mt-5 w-28"></div>
                    @foreach ($about['home_paragraphs'] as $p)
                        <p class="mt-5 text-base leading-relaxed text-slate-300">
                            {{ $p }}
                        </p>
                    @endforeach
                    <div class="mt-8">
                        <a href="{{ route('about') }}" class="btn-brand inline-flex rounded-full px-7 py-3.5 text-sm font-semibold">About Us</a>
                    </div>
                </div>

                <div class="stage-3d lg:col-span-6">
                    <div data-scroll-3d="right" data-tilt-3d class="relative overflow-hidden rounded-[2.25rem] shadow-[0_35px_90px_-20px_rgba(0,0,0,0.95)]">
                        <img src="{{ asset('images/about-strategy.jpg') }}" alt="About The Agency" loading="lazy" data-parallax-img class="h-72 w-full object-cover sm:h-96">
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#050812]/75 via-transparent to-transparent"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Open Editorial Testimonials (No Heavy Boxes) -->
    <section class="py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl" data-reveal="up">
                <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-red-light">Testimonials</p>
                <h2 class="mt-3 font-display text-3xl font-bold text-white sm:text-4xl">Our client testimonials says it all</h2>
            </div>

            <div class="stage-3d mt-14 grid gap-x-12 gap-y-12 md:grid-cols-2">
                @foreach ($testimonials as $idx => $item)
                    <blockquote data-scroll-3d="{{ $idx % 2 === 0 ? 'left' : 'right' }}" class="relative pt-6">
                        <div class="editorial-rule mb-6"></div>
                        <span class="font-display text-5xl leading-none text-brand-red-light/50">&ldquo;</span>
                        <p class="mt-1 text-lg leading-relaxed text-slate-200">
                            {{ $item['quote'] }}&rdquo;
                        </p>
                        <footer class="mt-5 flex items-center justify-between">
                            <div>
                                <p class="font-display text-sm font-bold text-white">{{ $item['author'] }}</p>
                                <p class="text-xs text-slate-400">{{ $item['location'] }}</p>
                            </div>
                            <span class="font-mono text-xs text-amber-300">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                        </footer>
                    </blockquote>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Open 3D Spatial Workflow (Introducing Our Work) -->
    <section class="py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center" data-reveal="up">
                <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-red-light">{{ $workflow['eyebrow'] }}</p>
                <h2 class="mt-3 font-display text-3xl font-bold text-white sm:text-4xl">{{ $workflow['title'] }}</h2>
                <p class="mt-4 text-base text-slate-300">{{ $workflow['subtitle'] }}</p>
            </div>

            <div class="stage-3d mt-16" data-workflow-track>
                <div class="relative mb-10 hidden px-10 sm:block" aria-hidden="true">
                    <div class="h-[3px] w-full overflow-hidden rounded-full bg-white/10">
                        <div class="h-full w-full origin-left bg-gradient-to-r from-brand-blue via-[#6b91e0] to-brand-red" data-scroll-fill style="transform: scaleX(0)"></div>
                    </div>
                    <div class="absolute inset-x-10 top-1/2 flex -translate-y-1/2 items-center justify-between">
                        @foreach ($workflow['steps'] as $step)
                            <span data-workflow-node class="workflow-node flex h-9 w-9 items-center justify-center rounded-full border border-white/20 bg-[#080d1e] font-mono text-xs font-bold text-white shadow-md">
                                {{ $step['number'] }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="grid gap-10 sm:grid-cols-3">
                    @foreach ($workflow['steps'] as $idx => $step)
                        <div data-workflow-card data-scroll-3d="{{ $idx === 1 ? 'tilt' : ($idx === 0 ? 'left' : 'right') }}" data-tilt-3d class="workflow-card relative rounded-3xl bg-white/[0.02] p-7 backdrop-blur-md">
                            <span class="font-display text-5xl font-bold text-white/10">{{ $step['number'] }}</span>
                            <h3 class="mt-3 font-display text-xl font-bold text-white">{{ $step['title'] }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $step['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-14 text-center" data-reveal="up">
                <h3 class="font-display text-2xl font-bold text-white">{{ $workflow['grow_title'] }}</h3>
                <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-slate-300">{{ $workflow['grow_body'] }}</p>
            </div>
        </div>
    </section>

    <!-- Open Editorial Consultation Banner -->
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="editorial-rule mb-10"></div>
            <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center" data-reveal="up">
                <div>
                    <h2 class="font-display text-2xl font-bold text-white sm:text-3xl">Get In Touch For A Free Consultation</h2>
                    <p class="mt-2 text-sm text-slate-300">We can create a digital sales strategy for your business that is bound to drive results.</p>
                </div>
                <a href="{{ route('locations.show', 'cochin') }}" class="btn-brand shrink-0 rounded-full px-7 py-4 text-sm font-semibold">Get in touch</a>
            </div>
            <div class="editorial-rule mt-10"></div>
        </div>
    </section>

    <!-- Floating Portrait Medallions for Team (Zero Mini Boxes) -->
    <section class="py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end" data-reveal="up">
                <div>
                    <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-blue-light">OUR PROFESSIONALS</p>
                    <h2 class="mt-3 font-display text-3xl font-bold text-white sm:text-4xl">Our Efficient Team Members</h2>
                </div>
                <a href="{{ route('team') }}" class="btn-ghost-dark self-start rounded-full px-6 py-2.5 text-sm font-medium">
                    Our Team &rarr;
                </a>
            </div>

            <div class="stage-3d mt-14 grid grid-cols-2 gap-x-6 gap-y-10 sm:grid-cols-4" data-stagger="70">
                @foreach ($team as $member)
                    <div data-tilt-3d class="group text-center" data-reveal="scale">
                        <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-brand-blue via-[#5b83d6] to-brand-red p-[2px] shadow-[0_18px_40px_-12px_rgba(58,91,156,0.5)] transition duration-300 group-hover:scale-105">
                            @if (!empty($member['photo']))
                                <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" class="h-full w-full rounded-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center rounded-full bg-[#080c1a] font-display text-lg font-bold text-white">
                                    {{ $member['initials'] }}
                                </div>
                            @endif
                        </div>
                        <h3 class="mt-4 font-display text-base font-bold text-white">{{ $member['name'] }}</h3>
                        <p class="mt-0.5 text-xs text-brand-blue-light">{{ $member['role'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Open Asymmetric Choose Trysocio Section -->
    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="stage-3d grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-6" data-reveal="left">
                    <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-red-light">Choose Trysocio as your digital marketing company in Kochi</p>
                    <div class="editorial-rule mt-4 w-24"></div>
                    @foreach ($about['why_choose'] as $why)
                        <p class="mt-4 text-sm leading-relaxed text-slate-300">{{ $why }}</p>
                    @endforeach
                    <p class="mt-5 font-display text-lg font-bold text-white">Need to improve your business?</p>
                    <div class="mt-6">
                        <a href="#consultation" class="btn-brand inline-flex rounded-full px-7 py-3.5 text-xs font-semibold uppercase tracking-wider">GET A PLAN NOW</a>
                    </div>
                </div>
                <div data-scroll-3d="right" data-tilt-3d class="relative overflow-hidden rounded-[2.25rem] shadow-[0_35px_90px_-20px_rgba(0,0,0,0.95)] lg:col-span-6">
                    <img src="{{ asset('images/academy-studio.jpg') }}" alt="Trysocio Digital Marketing Studio" loading="lazy" data-parallax-img class="h-64 w-full object-cover sm:h-80">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#050812]/70 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Open Editorial Blog Grid -->
    <section class="py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-reveal="up">
                <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-blue-light">Blog</p>
                <h2 class="mt-3 font-display text-3xl font-bold text-white sm:text-4xl">RECENT POINT OF VIEW</h2>
            </div>

            <div class="stage-3d mt-12 grid gap-10 md:grid-cols-3" data-stagger="100">
                @foreach ($blogs as $post)
                    <a href="{{ $post['url'] }}" target="_blank" rel="noopener" data-tilt-3d class="group flex flex-col justify-between pt-5" data-reveal="up">
                        <div>
                            <div class="editorial-rule mb-5 transition-all duration-300 group-hover:w-full"></div>
                            <h3 class="font-display text-lg font-bold text-white transition group-hover:text-brand-blue-light">{{ $post['title'] }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-400">{{ $post['excerpt'] }}</p>
                        </div>
                        <span class="mt-5 inline-flex items-center gap-1.5 text-xs font-semibold text-brand-blue-light group-hover:text-brand-red-light">Read More &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Get In Touch With Us -->
    <section id="consultation" class="py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
                <div class="space-y-6 lg:col-span-5" data-reveal="left">
                    <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-red-light">Get In Touch With Us</p>
                    <h2 class="font-display text-3xl font-bold text-white sm:text-4xl">
                        Need to improve the look of your products or your business?
                    </h2>

                    <div class="divide-y divide-white/10 pt-2">
                        @foreach ($locations as $slug => $loc)
                            <a href="{{ route('locations.show', $slug) }}" class="group block py-4 transition hover:pl-2">
                                <div class="flex items-center justify-between">
                                    <span class="font-display text-sm font-bold text-white transition group-hover:text-brand-blue-light">{{ $loc['city'] }}</span>
                                    <span class="font-mono text-[11px] text-brand-blue-light">{{ $loc['phone'] }}</span>
                                </div>
                                <p class="mt-1 text-xs text-slate-400">{{ $loc['address'] }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="stage-3d lg:col-span-7" data-reveal="right">
                    <div data-scroll-3d="right">
                        <x-proposal-form
                            heading="Get In Touch With Us"
                            subheading="Need to improve the look of your products or your business?"
                            sourcePage="home"
                        />
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

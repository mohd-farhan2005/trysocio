<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Trysocio — Digital Marketing Company in Kochi, Kerala')</title>
    <meta name="description" content="@yield('meta_description', 'Trysocio is a result-driven digital marketing agency in Kochi, Bangalore & Kannur offering SEO, Google Ads, Social Media Marketing, Web & App Development, and Design.')">

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-agency-canvas min-h-screen text-slate-100 antialiased selection:bg-brand-blue/50 selection:text-white">
    <div class="scroll-progress-track" aria-hidden="true">
        <div id="scroll-progress-fill" class="scroll-progress-fill"></div>
    </div>

    <div class="pointer-events-none fixed inset-0 bg-grid-pattern opacity-40" aria-hidden="true"></div>
    <div class="pointer-events-none fixed -left-32 top-1/4 -z-10 h-96 w-96 rounded-full bg-brand-blue/20 blur-[120px]" data-parallax="-0.14" aria-hidden="true"></div>
    <div class="pointer-events-none fixed -right-32 top-2/3 -z-10 h-96 w-96 rounded-full bg-brand-red/14 blur-[120px]" data-parallax="0.16" aria-hidden="true"></div>

    <!-- Navigation -->
    <header id="site-header" class="site-header sticky top-0 z-50 px-3 pt-3 sm:px-6 lg:px-8">
        <div class="floating-nav-shell mx-auto max-w-7xl rounded-2xl border border-white/10 bg-[#060916]/75 px-4 py-3 shadow-xl backdrop-blur-2xl transition-all duration-300 sm:px-5">
            <div class="flex items-center justify-between gap-4 xl:gap-6">
            <x-brand-logo />

            <nav class="hidden min-w-0 items-center gap-0.5 lg:flex xl:gap-1" aria-label="Primary Navigation">
                <a href="{{ route('home') }}" class="whitespace-nowrap rounded-lg px-2.5 py-2 text-[13px] font-medium transition xl:px-3 xl:text-sm {{ request()->routeIs('home') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">Home</a>

                <div class="group relative">
                    <button type="button" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-2.5 py-2 text-[13px] font-medium transition xl:px-3 xl:text-sm {{ request()->routeIs('about', 'team') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        Who Are We
                        <svg class="h-3.5 w-3.5 opacity-70 transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </button>
                    <div class="invisible absolute left-0 top-full pt-2 opacity-0 transition-all duration-150 group-hover:visible group-hover:opacity-100">
                        <div class="glass-card w-48 rounded-2xl p-2 shadow-2xl">
                            <a href="{{ route('about') }}" class="block rounded-xl px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">About</a>
                            <a href="{{ route('team') }}" class="block rounded-xl px-3.5 py-2.5 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Our Team</a>
                        </div>
                    </div>
                </div>

                <div class="group relative">
                    <button type="button" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-2.5 py-2 text-[13px] font-medium transition xl:px-3 xl:text-sm {{ request()->routeIs('services.*') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        Digital Marketing
                        <svg class="h-3.5 w-3.5 opacity-70 transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </button>
                    <div class="invisible absolute left-0 top-full pt-2 opacity-0 transition-all duration-150 group-hover:visible group-hover:opacity-100">
                        <div class="glass-card w-56 rounded-2xl p-2 shadow-2xl">
                            <a href="{{ route('services.show', 'seo-service') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">SEO</a>
                            <a href="{{ route('services.show', 'ppc-management-services') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Google Ads</a>
                            <a href="{{ route('services.show', 'social-media-marketing-services') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Social Media Marketing</a>
                            <a href="{{ route('services.show', 'video-marketing-services') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Video Marketing</a>
                            <a href="{{ route('services.show', 'whatsapp-marketing-company') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">WhatsApp Marketing</a>
                        </div>
                    </div>
                </div>

                <div class="group relative">
                    <button type="button" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-2.5 py-2 text-[13px] font-medium transition xl:px-3 xl:text-sm text-slate-300 hover:bg-white/5 hover:text-white">
                        Web Services &amp; Design
                        <svg class="h-3.5 w-3.5 opacity-70 transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </button>
                    <div class="invisible absolute left-0 top-full pt-2 opacity-0 transition-all duration-150 group-hover:visible group-hover:opacity-100">
                        <div class="glass-card w-72 rounded-2xl p-2.5 shadow-2xl">
                            <p class="px-3.5 pb-1 pt-1 font-mono text-[10px] uppercase tracking-wider text-brand-blue-light">Web Services</p>
                            <a href="{{ route('services.show', 'website-hosting-service') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Website Hosting</a>
                            <a href="{{ route('services.show', 'wordpress-development-services') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">WordPress Website Development</a>
                            <a href="{{ route('services.show', 'e-commerce-development-services') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Ecommerce Website Development</a>
                            <a href="{{ route('services.show', 'website-maintenance-company') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Website maintenance service</a>
                            <a href="{{ route('services.show', 'mobile-app-development-services') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Mobile App Development</a>
                            <a href="{{ route('services.show', 'web-application-development-services') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Web Application Development</a>
                            <a href="{{ route('services.show', 'crm-development-services') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">CRM Development</a>

                            <div class="my-2 border-t border-white/10"></div>
                            <p class="px-3.5 pb-1 pt-0.5 font-mono text-[10px] uppercase tracking-wider text-brand-red-light">Web Design</p>
                            <a href="{{ route('services.show', 'graphic-designing-services') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Graphic Designing</a>
                            <a href="{{ route('services.show', 'logo-design-services') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Logo Design</a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('training') }}" class="whitespace-nowrap rounded-lg px-2.5 py-2 text-[13px] font-medium transition xl:px-3 xl:text-sm {{ request()->routeIs('training') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">Digital Marketing Training</a>

                <div class="group relative">
                    <button type="button" class="inline-flex items-center gap-1 whitespace-nowrap rounded-lg px-2.5 py-2 text-[13px] font-medium transition xl:px-3 xl:text-sm {{ request()->routeIs('locations.*', 'contact') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        Contact Us
                        <svg class="h-3.5 w-3.5 opacity-70 transition-transform group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </button>
                    <div class="invisible absolute right-0 top-full pt-2 opacity-0 transition-all duration-150 group-hover:visible group-hover:opacity-100">
                        <div class="glass-card w-52 rounded-2xl p-2 shadow-2xl">
                            <a href="{{ route('locations.show', 'cochin') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Cochin</a>
                            <a href="{{ route('locations.show', 'bangalore') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Bangalore</a>
                            <a href="{{ route('locations.show', 'kannur') }}" class="block rounded-xl px-3.5 py-2 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Kannur</a>
                            <a href="{{ route('contact') }}" class="block rounded-xl px-3.5 py-2 text-sm text-brand-blue-light transition hover:bg-white/10">Contact Form</a>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="flex shrink-0 items-center gap-3">
                <a href="{{ route('contact') }}" class="btn-brand hidden whitespace-nowrap rounded-xl px-4 py-2.5 text-xs font-semibold uppercase tracking-wider sm:inline-flex">
                    GET A PLAN NOW
                </a>
                <button id="mobile-menu-toggle" type="button" aria-expanded="false" aria-label="Toggle Menu" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-200 hover:bg-white/10 lg:hidden">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-menu" class="mt-2 hidden rounded-2xl border border-white/10 bg-[#080b16]/95 px-4 pb-6 pt-4 shadow-2xl backdrop-blur-xl lg:hidden">
            <div class="flex flex-col space-y-1.5">
                <a href="{{ route('home') }}" class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-200 hover:bg-white/10">Home</a>
                <a href="{{ route('about') }}" class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-200 hover:bg-white/10">About Us</a>
                <a href="{{ route('services.index') }}" class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-200 hover:bg-white/10">Services</a>
                <a href="{{ route('team') }}" class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-200 hover:bg-white/10">Our Team</a>
                <a href="{{ route('training') }}" class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-200 hover:bg-white/10">Digital Marketing Training</a>
                <div class="pt-2">
                    <p class="px-3.5 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Branches</p>
                    <div class="grid grid-cols-2 gap-1.5">
                        @foreach (config('trysocio.locations') as $slug => $loc)
                            <a href="{{ route('locations.show', $slug) }}" class="rounded-xl border border-white/5 bg-white/[0.03] px-3 py-2 text-xs font-medium text-slate-200 hover:bg-white/10">{{ $loc['city'] }}</a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ route('contact') }}" class="btn-brand mt-3 block rounded-xl px-4 py-3 text-center text-sm font-semibold">Get Free Consultation</a>
            </div>
        </div>
        </div>
    </header>

    <main class="relative z-10">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="relative z-10 mt-24 border-t border-white/10 bg-[#05060b]/90">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-4" data-stagger="80">
                <div class="space-y-4" data-reveal="up">
                    <x-brand-logo />
                    <h5 class="font-display text-sm font-semibold text-white">Need to improve your business?</h5>
                    <p class="text-sm leading-relaxed text-slate-400">
                        Our experience, knowledge, and conversion-focused approach make us the ideal choice for your digital marketing company.
                    </p>
                    <div class="flex items-center gap-3 pt-1">
                        <a href="{{ config('trysocio.brand.socials.linkedin') }}" target="_blank" rel="noopener" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-slate-300 transition hover:border-brand-blue-light/60 hover:text-white" aria-label="LinkedIn">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77Z"/></svg>
                        </a>
                        <a href="{{ config('trysocio.brand.socials.instagram') }}" target="_blank" rel="noopener" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-slate-300 transition hover:border-brand-red-light/60 hover:text-white" aria-label="Instagram">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3Z"/></svg>
                        </a>
                    </div>
                </div>

                <div data-reveal="up">
                    <h5 class="font-display text-sm font-semibold uppercase tracking-wider text-white">What We Do</h5>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                        <li><a href="{{ route('services.show', 'seo-service') }}" class="transition hover:text-brand-blue-light">Search Engine Optimization</a></li>
                        <li><a href="{{ route('services.show', 'ppc-management-services') }}" class="transition hover:text-brand-blue-light">Google Ads Advertising</a></li>
                        <li><a href="{{ route('services.show', 'social-media-marketing-services') }}" class="transition hover:text-brand-blue-light">Social Media Marketing</a></li>
                        <li><a href="{{ route('services.show', 'wordpress-development-services') }}" class="transition hover:text-brand-blue-light">Website Development</a></li>
                    </ul>
                </div>

                <div data-reveal="up">
                    <h5 class="font-display text-sm font-semibold uppercase tracking-wider text-white">Meet Our Training Institute</h5>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                        <li><a href="{{ route('training') }}" class="transition hover:text-brand-blue-light">Digital Marketing Training</a></li>
                        <li><a href="{{ config('trysocio.brand.academy_url') }}" target="_blank" rel="noopener" class="transition hover:text-brand-blue-light">Trysocio Digital Academy ↗</a></li>
                        <li><a href="{{ route('about') }}" class="transition hover:text-brand-blue-light">About</a></li>
                        <li><a href="{{ route('team') }}" class="transition hover:text-brand-blue-light">Our Team</a></li>
                    </ul>
                </div>

                <div data-reveal="up">
                    <h5 class="font-display text-sm font-semibold uppercase tracking-wider text-white">Contact Us</h5>
                    <ul class="mt-4 space-y-3 text-sm text-slate-400">
                        @foreach (config('trysocio.brand.phones') as $phone)
                            <li>
                                <span class="block text-xs uppercase tracking-wider text-slate-500">{{ $phone['label'] }}</span>
                                <a href="tel:{{ $phone['tel'] }}" class="font-medium text-slate-200 transition hover:text-brand-red-light">{{ $phone['display'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ config('trysocio.brand.whatsapp') }}" target="_blank" rel="noopener" class="mt-5 inline-flex items-center gap-2 rounded-xl border border-emerald-400/30 bg-emerald-500/10 px-4 py-2.5 text-xs font-semibold text-emerald-300 transition hover:bg-emerald-500/20">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        WhatsApp Us Directly
                    </a>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 text-xs text-slate-500 sm:flex-row">
                <p>{{ config('trysocio.brand.copyright') }}</p>
                <p>Kochi • Bangalore • Kannur • Düsseldorf</p>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Quick Action -->
    <a href="{{ config('trysocio.brand.whatsapp') }}" target="_blank" rel="noopener" class="fixed bottom-5 right-5 z-40 inline-flex items-center gap-2.5 rounded-full border border-emerald-400/40 bg-[#0b1817]/90 px-4 py-3 text-xs font-semibold text-emerald-200 shadow-2xl shadow-emerald-950/60 backdrop-blur-lg transition hover:-translate-y-0.5 hover:bg-emerald-950/90" aria-label="Chat on WhatsApp">
        <span class="relative flex h-2.5 w-2.5">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
        </span>
        WhatsApp Us
    </a>
</body>
</html>

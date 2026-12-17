<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Console') — Trysocio</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-agency-canvas min-h-screen text-slate-100 antialiased">
    @php
        $newEnquiriesCount = \App\Models\Inquiry::where('status', 'new')->count();
        $branchesCount = \App\Models\Branch::count();
        $blogsCount = \App\Models\Blog::count();
        $placementsCount = \App\Models\Placement::count();

        $navGroups = [
            'Overview' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
                ['label' => 'Enquiries', 'route' => 'admin.enquiries.index', 'active' => 'admin.enquiries.*', 'badge' => $newEnquiriesCount > 0 ? $newEnquiriesCount . ' New' : null, 'badgeColor' => 'bg-brand-red/20 text-brand-red-light border-brand-red/35'],
            ],
            'Agency & Academy' => [
                ['label' => 'Branches', 'route' => 'admin.branches.index', 'active' => 'admin.branches.*', 'badge' => $branchesCount],
                ['label' => 'Services & Courses', 'route' => 'admin.programs.index', 'active' => 'admin.programs.*'],
                ['label' => 'Categories', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*'],
                ['label' => 'Faculty & Team', 'route' => 'admin.faculty.index', 'active' => 'admin.faculty.*'],
                ['label' => 'Testimonials', 'route' => 'admin.testimonials.index', 'active' => 'admin.testimonials.*'],
                ['label' => 'Placements', 'route' => 'admin.placements.index', 'active' => 'admin.placements.*', 'badge' => $placementsCount ?: null],
            ],
            'Content & Media' => [
                ['label' => 'Blogs & Articles', 'route' => 'admin.blogs.index', 'active' => 'admin.blogs.*', 'badge' => $blogsCount ?: null],
                ['label' => 'Events & Workshops', 'route' => 'admin.events.index', 'active' => 'admin.events.*'],
                ['label' => 'Gallery', 'route' => 'admin.gallery.index', 'active' => 'admin.gallery.*'],
                ['label' => 'Media Library', 'route' => 'admin.media.index', 'active' => 'admin.media.*'],
            ],
            'Configuration & Settings' => [
                ['label' => 'Navigation Menus', 'route' => 'admin.menus.index', 'active' => 'admin.menus.*'],
                ['label' => 'SEO & Sitemap', 'route' => 'admin.seo.index', 'active' => 'admin.seo.*'],
                ['label' => 'Website Settings', 'route' => 'admin.settings.index', 'active' => 'admin.settings.*'],
            ],
            'System & Security' => [
                ['label' => 'Staff & Users', 'route' => 'admin.users.index', 'active' => 'admin.users.*'],
                ['label' => 'Activity Logs', 'route' => 'admin.activity-logs.index', 'active' => 'admin.activity-logs.*'],
            ],
        ];
    @endphp

    <div class="flex min-h-screen">
        <!-- Left Command Sidebar -->
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 hidden w-72 flex-col border-r border-white/10 bg-[#050814]/95 backdrop-blur-2xl lg:flex">
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Trysocio" class="h-7 w-auto object-contain brightness-110 drop-shadow-[0_2px_10px_rgba(125,162,240,0.3)]">
                    <span class="font-mono text-[10px] uppercase tracking-widest text-brand-blue-light">Console</span>
                </a>
                <button type="button" onclick="document.getElementById('admin-sidebar').classList.add('hidden')" class="rounded-lg p-1.5 text-slate-400 hover:bg-white/10 lg:hidden">&times;</button>
            </div>

            <nav class="flex-1 space-y-5 overflow-y-auto px-3.5 py-5">
                @foreach ($navGroups as $groupName => $items)
                    <div>
                        <p class="px-3 pb-1.5 font-mono text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-500">{{ $groupName }}</p>
                        <div class="space-y-0.5">
                            @foreach ($items as $item)
                                @php $isActive = request()->routeIs($item['active']); @endphp
                                <a href="{{ route($item['route']) }}"
                                   class="flex items-center justify-between rounded-xl px-3 py-2 text-[13px] font-medium transition {{ $isActive ? 'bg-gradient-to-r from-brand-blue/35 to-brand-red/20 text-white border border-brand-blue-light/30 shadow-sm' : 'text-slate-300 hover:bg-white/[0.05] hover:text-white' }}">
                                    <span class="truncate">{{ $item['label'] }}</span>
                                    @if (!empty($item['badge']))
                                        <span class="rounded-full border px-2 py-0.5 font-mono text-[10px] {{ $item['badgeColor'] ?? 'border-white/10 bg-white/10 text-slate-300' }}">
                                            {{ $item['badge'] }}
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-4">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn-ghost-dark flex w-full items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs font-semibold">
                    View Live Website ↗
                </a>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex min-w-0 flex-1 flex-col lg:pl-72">
            <!-- Top Bar -->
            <header class="sticky top-0 z-40 border-b border-white/10 bg-[#060916]/85 backdrop-blur-xl">
                <div class="flex items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="const s=document.getElementById('admin-sidebar'); s.classList.toggle('hidden'); s.classList.toggle('flex');" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-slate-200 lg:hidden" aria-label="Toggle Menu">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                        </button>
                        <div>
                            <h1 class="font-display text-lg font-bold text-white sm:text-xl">@yield('page_title', 'Dashboard Overview')</h1>
                            @hasSection('page_subtitle')
                                <p class="text-xs text-slate-400">@yield('page_subtitle')</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden items-center gap-2.5 rounded-xl border border-white/10 bg-white/[0.04] px-3 py-1.5 sm:flex">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-br from-brand-blue to-brand-red text-xs font-bold text-white">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </span>
                            <div class="leading-tight">
                                <p class="text-xs font-semibold text-white">{{ auth()->user()->name }}</p>
                                <p class="font-mono text-[10px] text-brand-blue-light">{{ auth()->user()->role }}</p>
                            </div>
                        </div>

                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-xl border border-brand-red/30 bg-brand-red/10 px-3.5 py-2 text-xs font-semibold text-brand-red-light transition hover:bg-brand-red/25">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Flash Messages & Validation Errors -->
            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                @if (session('admin_success'))
                    <div class="mb-6 rounded-2xl border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                        {{ session('admin_success') }}
                    </div>
                @endif

                @if (session('admin_error'))
                    <div class="mb-6 rounded-2xl border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                        {{ session('admin_error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                        <ul class="list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

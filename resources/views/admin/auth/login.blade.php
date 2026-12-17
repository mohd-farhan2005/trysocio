<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Console Login — Trysocio</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-agency-canvas flex min-h-screen items-center justify-center p-4 text-slate-100 antialiased">
    <div class="pointer-events-none fixed inset-0 bg-grid-pattern opacity-40" aria-hidden="true"></div>

    <div class="glass-card relative z-10 w-full max-w-md overflow-hidden rounded-3xl p-8 shadow-2xl">
        <div class="pointer-events-none absolute -right-16 -top-16 h-44 w-44 rounded-full bg-brand-red/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-16 -left-16 h-44 w-44 rounded-full bg-brand-blue/25 blur-3xl"></div>

        <div class="relative z-10 text-center">
            <img src="{{ asset('images/logo.png') }}" alt="Trysocio" class="mx-auto h-10 w-auto object-contain brightness-110 drop-shadow-[0_2px_12px_rgba(125,162,240,0.3)]">
            <h1 class="mt-5 font-display text-2xl font-bold text-white">Trysocio Admin Console</h1>
            <p class="mt-1 text-xs text-slate-400">Sign in to manage branches, services, enquiries &amp; CMS</p>
        </div>

        @if ($errors->any())
            <div class="relative z-10 mt-5 rounded-xl border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-xs text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="relative z-10 mt-6 space-y-4">
            @csrf
            <div>
                <label class="admin-label">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@trysocio.com" class="admin-input">
            </div>

            <div>
                <label class="admin-label">Password</label>
                <input type="password" name="password" required placeholder="••••••••••••" class="admin-input">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="remember" class="rounded border-white/20 bg-white/5 text-brand-blue">
                    Remember me
                </label>
                <span class="font-mono text-[11px] text-emerald-300">Protected Session</span>
            </div>

            <button type="submit" class="btn-brand w-full rounded-xl px-5 py-3.5 text-sm font-semibold">
                Sign In to Dashboard
            </button>
        </form>

        <div class="relative z-10 mt-6 border-t border-white/10 pt-4 text-center">
            <a href="{{ route('home') }}" class="text-xs text-slate-400 transition hover:text-brand-blue-light">
                &larr; Back to Main Website
            </a>
        </div>
    </div>
</body>
</html>

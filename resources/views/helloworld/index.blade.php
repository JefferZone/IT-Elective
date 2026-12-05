<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyApp — Modern Laravel Workspace</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-950 text-slate-200 antialiased min-h-screen flex flex-col selection:bg-indigo-500 selection:text-white">

    <!-- Subtle Top Ambient Glow -->
    <div class="pointer-events-none fixed inset-x-0 top-0 -z-10 flex justify-center overflow-hidden">
        <div class="h-64 w-[48rem] rounded-full bg-gradient-to-r from-indigo-600/20 via-purple-600/20 to-cyan-500/20 blur-3xl"></div>
    </div>

    <!-- Glassmorphic Navigation Bar -->
    <header class="sticky top-0 z-50 border-b border-slate-800/80 bg-slate-950/75 backdrop-blur-md">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 text-white font-bold shadow-lg shadow-indigo-500/25 group-hover:scale-105 transition">
                    M
                </span>
                <span class="font-bold text-lg tracking-tight text-white">MyApp</span>
            </a>

            <nav class="flex items-center gap-1 sm:gap-2">
                <a href="{{ url('/') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-white bg-slate-800/70">
                    Home
                </a>
                <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800/40 transition">
                    Dashboard
                </a>
                <a href="{{ route('profile.edit') }}" class="px-3 py-2 rounded-lg text-sm font-medium text-slate-400 hover:text-white hover:bg-slate-800/40 transition">
                    Profile
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
        
        <!-- Hero Section -->
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-300 text-xs font-medium mb-6">
                <span class="h-1.5 w-1.5 rounded-full bg-indigo-400 animate-pulse"></span>
                Laravel + Tailwind CSS v4 Ready [0.1.1]
            </div>

            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight mb-5">
                Build faster with a modern <span class="bg-gradient-to-r from-indigo-400 via-purple-400 to-cyan-400 bg-clip-text text-transparent">Laravel workspace.</span>
            </h1>

            <p class="text-lg text-slate-400 leading-relaxed mb-8">
                Welcome to your application. Everything is wired up with Tailwind CSS v4 utilities and your Breeze authentication routes so you can jump straight into shipping features [0.1.1].
            </p>

            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('dashboard') }}" 
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm shadow-lg shadow-indigo-600/25 transition">
                    Go to Dashboard
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
                <a href="{{ route('profile.edit') }}" 
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-200 border border-slate-800 font-semibold text-sm transition">
                    Edit Profile
                </a>
            </div>
        </div>

        <!-- Bento Feature Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-16">
            <!-- Card 1 -->
            <div class="rounded-2xl bg-slate-900/60 border border-slate-800/80 p-6 hover:border-slate-700 transition">
                <div class="h-10 w-10 rounded-lg bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-white mb-2">Dashboard Overview</h2>
                <p class="text-sm text-slate-400 leading-relaxed mb-4">
                    Monitor activity, manage your data, and access your authenticated workspace tools.
                </p>
                <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 transition">
                    Open Dashboard &rarr;
                </a>
            </div>

            <!-- Card 2 -->
            <div class="rounded-2xl bg-slate-900/60 border border-slate-800/80 p-6 hover:border-slate-700 transition">
                <div class="h-10 w-10 rounded-lg bg-purple-500/10 border border-purple-500/20 flex items-center justify-center text-purple-400 mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-white mb-2">Account &amp; Security</h2>
                <p class="text-sm text-slate-400 leading-relaxed mb-4">
                    Update your profile details, email address, and password settings in one place.
                </p>
                <a href="{{ route('profile.edit') }}" class="text-xs font-semibold text-purple-400 hover:text-purple-300 transition">
                    Manage Profile &rarr;
                </a>
            </div>

            <!-- Card 3 -->
            <div class="rounded-2xl bg-slate-900/60 border border-slate-800/80 p-6 hover:border-slate-700 transition">
                <div class="h-10 w-10 rounded-lg bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center text-cyan-400 mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h2 class="text-base font-semibold text-white mb-2">Tailwind v4 Browser Engine</h2>
                <p class="text-sm text-slate-400 leading-relaxed mb-4">
                    Zero-build styling powered by the `@tailwindcss/browser@4` runtime script [0.1.1].
                </p>
                <a href="{{ url('/') }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 transition">
                    Explore Views &rarr;
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800/80 py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <p>&copy; {{ date('Y') }} MyApp. All rights reserved.</p>
            <p>Built with Laravel &amp; Tailwind CSS v4 [0.1.1]</p>
        </div>
    </footer>

</body>
</html>

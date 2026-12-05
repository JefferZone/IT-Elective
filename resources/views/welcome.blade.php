<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(135deg, #020617 0%, #1e1b4b 50%, #0f172a 100%);
            color: #f8fafc;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Navbar */
        .navbar {
            width: 100%;
            max-width: 1050px;
            margin: 0 auto;
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 1.15rem;
        }

        .brand-badge {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #6366f1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.45);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .nav-link {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.9rem;
            padding: 0.55rem 0.95rem;
            border-radius: 8px;
            transition: background 0.2s, color 0.2s;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .btn-primary {
            background: #6366f1;
            color: #ffffff;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.6rem 1.2rem;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35);
            transition: background 0.2s, transform 0.2s;
            display: inline-block;
        }

        .btn-primary:hover {
            background: #4f46e5;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.6rem 1.2rem;
            border-radius: 10px;
            transition: background 0.2s;
            display: inline-block;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        /* Main Container */
        .container {
            width: 100%;
            max-width: 1050px;
            margin: 0 auto;
            padding: 1rem 2rem 3rem;
            flex: 1;
        }

        /* Hero Card */
        .hero-card {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(12px);
            margin-bottom: 2.5rem;
        }

        .hero-left {
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .version-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(99, 102, 241, 0.2);
            border: 1px solid rgba(129, 140, 248, 0.3);
            color: #a5b4fc;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            margin-bottom: 1.15rem;
            width: fit-content;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #818cf8;
        }

        .hero-title {
            font-size: 2.25rem;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 0.75rem;
        }

        .hero-subtitle {
            color: #cbd5e1;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.75rem;
        }

        .resource-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 1.75rem;
        }

        .resource-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.8rem 1rem;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.2s, transform 0.2s;
        }

        .resource-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(4px);
        }

        .resource-item strong {
            color: #a5b4fc;
        }

        .action-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .hero-right {
            background: linear-gradient(135deg, #4f46e5 0%, #7e22ce 55%, #e11d48 100%);
            padding: 2.25rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .framework-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.25em;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 700;
        }

        .framework-name {
            font-size: 3.5rem;
            font-weight: 900;
            letter-spacing: -0.03em;
            margin-top: 0.25rem;
        }

        .framework-version {
            font-size: 3.25rem;
            font-weight: 800;
            color: #fecdd3;
            line-height: 1;
        }

        /* Posts Section */
        .posts-section {
            margin-top: 1rem;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }

        .section-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #f1f5f9;
        }

        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.25rem;
        }

        .post-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1rem;
            transition: transform 0.2s, background 0.2s, border-color 0.2s;
        }

        .post-card:hover {
            transform: translateY(-3px);
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(129, 140, 248, 0.45);
        }

        .post-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .post-author-wrap {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .author-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #ec4899);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            color: #fff;
            flex-shrink: 0;
        }

        .author-name {
            font-weight: 600;
            font-size: 0.92rem;
            color: #f1f5f9;
        }

        .post-date {
            font-size: 0.76rem;
            color: #94a3b8;
        }

        .post-badge {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #a5b4fc;
            background: rgba(99, 102, 241, 0.18);
            border: 1px solid rgba(129, 140, 248, 0.3);
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            white-space: nowrap;
        }

        .post-description {
            color: #cbd5e1;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .empty-state {
            grid-column: 1 / -1;
            background: rgba(255, 255, 255, 0.04);
            border: 1px dashed rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 2.5rem;
            text-align: center;
            color: #94a3b8;
            font-size: 0.95rem;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 1.5rem;
            font-size: 0.82rem;
            color: #94a3b8;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Slide-Up Animation */
        @keyframes slideUpFade {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide-up {
            animation: slideUpFade 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @media (max-width: 768px) {
            .hero-card {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <a href="{{ url('/welcome') }}" class="brand">
            <span class="brand-badge">L</span>
            <span>{{ config('app.name', 'Laravel') }}</span>
        </a>

        @if (Route::has('login'))
            <nav class="nav-links">
                <a href="{{ url('/helloworld') }}" class="nav-link">Hello World</a>

                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Log in</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary">Register</a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <main class="container animate-slide-up">

        <section class="hero-card">
            <div class="hero-left">
                <div>
                    <div class="version-pill">
                        <span class="dot"></span>
                        <span>Laravel v{{ app()->version() }}</span>
                    </div>

                    <h1 class="hero-title">Let's get started</h1>
                    <p class="hero-subtitle">
                        With so many options available to you, we suggest you start with the following:
                    </p>

                    <ul class="resource-list">
                        <li>
                            <a href="https://laravel.com/docs" target="_blank" class="resource-item">
                                <span>Read the <strong>Documentation</strong></span>
                                <span>&rarr;</span>
                            </a>
                        </li>
                        <li>
                            <a href="https://laracasts.com" target="_blank" class="resource-item">
                                <span>Watch video tutorials at <strong>Laracasts</strong></span>
                                <span>&rarr;</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="action-row">
                    <a href="https://cloud.laravel.com" target="_blank" class="btn-primary">Deploy now</a>
                    <a href="https://github.com/laravel/framework/blob/13.x/CHANGELOG.md" target="_blank" class="btn-secondary">View changelog</a>
                </div>
            </div>

            <div class="hero-right">
                <span class="framework-label">Framework</span>
                <div class="framework-name">Laravel</div>
                <div class="framework-version">13</div>
            </div>
        </section>

        <section class="posts-section">
            <div class="section-header">
                <h2 class="section-title">Community Posts</h2>
            </div>

            <div class="posts-grid">
                @forelse($posts ?? [] as $post)
                    <article class="post-card">
                        <div class="post-header">
                            <div class="post-author-wrap">
                                <div class="author-avatar">
                                    {{ strtoupper(substr($post->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="author-name">{{ $post->user->name ?? 'Unknown User' }}</div>
                                    <div class="post-date">{{ $post->created_at?->format('M d Y') }}</div>
                                </div>
                            </div>
                            <span class="post-badge">POST#{{ $post->id }}</span>
                        </div>

                        <p class="post-description">{{ $post->description }}</p>
                    </article>
                @empty
                    <div class="empty-state">
                        <p>No post available.</p>
                    </div>
                @endforelse
            </div>
        </section>

    </main>

    <footer class="footer">
        <p>Cuyos, Kent Jefferson B.</p>
    </footer>

</body>
</html>

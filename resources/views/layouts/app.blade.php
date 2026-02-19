<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechNova Sinergi — Digital Innovation Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0a0a0f;
            --ink-soft: #1c1c2e;
            --cream: #f7f6f2;
            --accent: #3b5bdb;
            --accent-glow: #4c6ef5;
            --gold: #f59f00;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, .font-display {
            font-family: 'Syne', sans-serif;
        }

        /* ── NOISE TEXTURE OVERLAY ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 999;
            opacity: 0.5;
        }

        /* ── NAV ── */
        .nav-glass {
            background: rgba(247, 246, 242, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(10, 10, 15, 0.08);
        }

        .nav-link {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 11px;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #6b6b80;
            transition: color 0.2s;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        .nav-link:hover, .nav-link.active { color: var(--accent); }

        /* ── MARQUEE ── */
        .marquee-track {
            display: flex;
            width: max-content;
            animation: marquee 28s linear infinite;
        }

        @keyframes marquee {
            from { transform: translateX(0); }
            to { transform: translateX(-50%); }
        }

        /* ── CARD HOVER ── */
        .stat-card {
            background: white;
            border: 1px solid rgba(10, 10, 15, 0.07);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease, background 0.4s;
        }

        .stat-card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 32px 64px -12px rgba(59, 91, 219, 0.18);
            background: var(--ink);
        }

        .stat-card:hover .stat-label { color: #6b6b80; }
        .stat-card:hover .stat-num { color: white; }
        .stat-card:hover .stat-icon { background: rgba(255,255,255,0.08); color: var(--accent-glow); }

        /* ── BENTO BOX ── */
        .bento-card {
            background: white;
            border: 1px solid rgba(10, 10, 15, 0.07);
            border-radius: 24px;
            padding: 32px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .bento-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 48px -8px rgba(10, 10, 15, 0.12);
        }

        /* ── BUTTONS ── */
        .btn-primary {
            background: var(--ink);
            color: white;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.08em;
            padding: 16px 36px;
            border-radius: 100px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--accent);
            transform: translateX(-100%);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-primary:hover::before { transform: translateX(0); }
        .btn-primary span { position: relative; z-index: 1; }
        .btn-primary:hover { box-shadow: 0 12px 32px rgba(59, 91, 219, 0.35); }

        .btn-ghost {
            color: var(--ink);
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.08em;
            padding: 14px 36px;
            border-radius: 100px;
            border: 2px solid rgba(10, 10, 15, 0.15);
            transition: all 0.3s ease;
        }

        .btn-ghost:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        /* ── GRADIENT TEXT ── */
        .gradient-text {
            background: linear-gradient(135deg, var(--accent) 0%, #7048e8 50%, #f03e3e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── SCROLL REVEAL ── */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ── BADGE ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(59, 91, 219, 0.08);
            border: 1px solid rgba(59, 91, 219, 0.18);
            border-radius: 100px;
            padding: 6px 16px;
            font-family: 'Syne', sans-serif;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--accent);
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent);
            animation: pulse-dot 2s infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.8); }
        }

        /* ── FLOATING ACCENT BLOBS ── */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
        }

        /* ── ABOUT IMAGE FRAME ── */
        .img-frame {
            position: relative;
        }

        .img-frame::before {
            content: '';
            position: absolute;
            inset: -12px;
            border-radius: 40px;
            border: 2px solid rgba(59, 91, 219, 0.2);
            transform: rotate(2deg);
        }

        .img-frame::after {
            content: '';
            position: absolute;
            inset: -24px;
            border-radius: 44px;
            border: 1px solid rgba(59, 91, 219, 0.08);
            transform: rotate(-1deg);
        }

        /* ── FOOTER ── */
        .footer-ink {
            background: var(--ink);
        }
    </style>
</head>
<body>

    <!-- ══ NAVIGATION ══ -->
    <nav class="nav-glass sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 md:px-10 py-5 flex justify-between items-center">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="relative w-9 h-9 flex items-center justify-center">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl transition-all duration-300 group-hover:rounded-2xl group-hover:rotate-6 shadow-lg"></div>
                    <svg class="relative w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <div>
                    <div style="font-family: 'Syne', sans-serif; font-weight: 800; font-size: 17px; letter-spacing: -0.03em; line-height: 1;">
                        TECH<span style="color: var(--accent);">NOVA</span>
                    </div>
                    <div style="font-size: 9px; font-weight: 500; letter-spacing: 0.2em; color: #9999aa; text-transform: uppercase; line-height: 1; margin-top: 2px;">Sinergi Indonesia</div>
                </div>
            </a>

            <!-- Nav Links -->
            <div class="hidden md:flex items-center gap-10">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('karyawan') }}" class="nav-link {{ request()->routeIs('karyawan') ? 'active' : '' }}">Karyawan</a>
                <a href="{{ route('proyek') }}" class="nav-link {{ request()->routeIs('proyek') ? 'active' : '' }}">Proyek</a>
            </div>
        </div>
    </nav>

    <!-- ══ MAIN CONTENT ══ -->
    <main>@yield('content')</main>

    <!-- ══ FOOTER ══ -->
    <footer class="footer-ink text-white mt-20">
        <!-- Marquee Strip -->
        <div class="border-b border-white/10 py-5 overflow-hidden">
            <div class="marquee-track" style="font-family: 'Syne', sans-serif; font-size: 12px; font-weight: 700; letter-spacing: 0.15em; color: rgba(255,255,255,0.3); text-transform: uppercase;">
                @php $items = ['Digital Innovation', 'Data Integration', 'Tech Synergy', 'Elite Talent', 'Strategic Division', 'Active Projects', 'Digital Innovation', 'Data Integration', 'Tech Synergy', 'Elite Talent', 'Strategic Division', 'Active Projects']; @endphp
                @foreach(array_merge($items, $items) as $item)
                    <span class="mx-10">{{ $item }}</span><span class="text-blue-500 mx-2">✦</span>
                @endforeach
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 md:px-10 py-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-16">
                <!-- Brand -->
                <div>
                    <div style="font-family: 'Syne', sans-serif; font-weight: 800; font-size: 22px; letter-spacing: -0.03em; margin-bottom: 12px;">
                        TECH<span style="color: #4c6ef5;">NOVA</span>
                    </div>
                    <p style="font-size: 14px; line-height: 1.8; color: rgba(255,255,255,0.45); max-width: 280px;">
                        Mendobrak batas digital. Menyinergikan data, divisi, dan talenta terbaik Indonesia.
                    </p>
                </div>

                <!-- Links -->
                <div>
                    <div style="font-family: 'Syne', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: rgba(255,255,255,0.3); margin-bottom: 16px;">Navigasi</div>
                    <div class="flex flex-col gap-3">
                        @foreach(['Home' => 'home', 'Karyawan' => 'karyawan', 'Proyek' => 'proyek'] as $label => $route)
                        <a href="{{ route($route) }}" style="font-size: 14px; color: rgba(255,255,255,0.6); transition: color 0.2s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='rgba(255,255,255,0.6)'">{{ $label }}</a>
                        @endforeach
                    </div>
                </div>

                <!-- Contact -->
                <div>
                    <div style="font-family: 'Syne', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: rgba(255,255,255,0.3); margin-bottom: 16px;">Kontak</div>
                    <p style="font-size: 14px; color: rgba(255,255,255,0.6);">hello@technova.id</p>
                    <p style="font-size: 14px; color: rgba(255,255,255,0.6); margin-top: 4px;">Jakarta, Indonesia</p>
                </div>
            </div>

            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p style="font-size: 12px; color: rgba(255,255,255,0.3);">© {{ date('Y') }} PT. TechNova Sinergi Indonesia. All rights reserved.</p>
                <p style="font-size: 12px; color: rgba(255,255,255,0.2);">Crafted with precision &amp; passion.</p>
            </div>
        </div>
    </footer>

    <script>
        // Scroll reveal
        const reveals = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
        }, { threshold: 0.1 });
        reveals.forEach(el => observer.observe(el));
    </script>
</body>
</html>
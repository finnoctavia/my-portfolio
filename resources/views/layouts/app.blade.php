<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Ar-jay Molina — Full Stack Laravel Developer. Building modern web applications." />
    <title>@yield('title', 'Ar-jay Molina | Laravel Developer')</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">

    {{-- TailwindCSS CDN (for development — use npm for production) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Custom Tailwind Config --}}
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        mono: ['"Space Mono"', 'monospace'],
                        sans: ['"DM Sans"', 'sans-serif'],
                    },
                    colors: {
                        accent: '#00FF94',
                        dark:   '#0A0A0F',
                        card:   '#111118',
                        border: '#1E1E2E',
                    },
                    animation: {
                        'fade-up':    'fadeUp 0.6s ease forwards',
                        'fade-in':    'fadeIn 0.8s ease forwards',
                        'blink':      'blink 1s step-end infinite',
                        'float':      'float 3s ease-in-out infinite',
                        'slide-left': 'slideLeft 0.5s ease forwards',
                    },
                    keyframes: {
                        fadeUp:    { '0%': {opacity:'0', transform:'translateY(30px)'}, '100%': {opacity:'1', transform:'translateY(0)'} },
                        fadeIn:    { '0%': {opacity:'0'}, '100%': {opacity:'1'} },
                        blink:     { '0%,100%': {opacity:'1'}, '50%': {opacity:'0'} },
                        float:     { '0%,100%': {transform:'translateY(0)'}, '50%': {transform:'translateY(-12px)'} },
                        slideLeft: { '0%': {opacity:'0', transform:'translateX(40px)'}, '100%': {opacity:'1', transform:'translateX(0)'} },
                    }
                }
            }
        }
    </script>

    {{-- Global Styles --}}
    <style>
        body { background-color: #0A0A0F; color: #E2E8F0; font-family: 'DM Sans', sans-serif; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0A0A0F; }
        ::-webkit-scrollbar-thumb { background: #00FF94; border-radius: 3px; }

        /* Noise texture overlay */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none; z-index: 0;
        }

        /* Glow effect */
        .glow { text-shadow: 0 0 20px #00FF9450, 0 0 40px #00FF9420; }
        .glow-border { box-shadow: 0 0 20px #00FF9420, inset 0 0 20px #00FF9405; }

        /* Active nav link */
        .nav-active { color: #00FF94 !important; }
        .nav-active::after { width: 100% !important; }

        /* Section fade-in on scroll */
        .reveal { opacity: 0; transform: translateY(40px); transition: all 0.7s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #00FF94, #00D4FF);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Card hover */
        .project-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .project-card:hover { transform: translateY(-8px); box-shadow: 0 20px 60px #00FF9415; }

        /* Skill bar */
        .skill-bar { height: 4px; background: #1E1E2E; border-radius: 2px; overflow: hidden; }
        .skill-fill { height: 100%; background: linear-gradient(90deg, #00FF94, #00D4FF); border-radius: 2px; width: 0; transition: width 1.2s ease; }

        /* Cursor blink */
        .cursor::after { content: '|'; animation: blink 1s step-end infinite; color: #00FF94; }
    </style>

    @stack('head')
</head>
<body class="relative min-h-screen">

    {{-- ========== NAVIGATION ========== --}}
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
        <div class="max-w-6xl mx-auto px-6 py-4">
            <div class="flex items-center justify-between">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="{{ asset('images/logo.png') }}" alt="Ar-jay Molina Logo" class="h-10 w-auto">
                </a>

                {{-- Desktop Nav Links --}}
                <div class="hidden md:flex items-center gap-8">

                    <a href="{{ route('home') }}"
                       class="relative font-mono text-sm text-gray-400 hover:text-accent transition-colors duration-200 group {{ request()->routeIs('home') ? 'nav-active' : '' }}">
                        Home
                        <span class="absolute -bottom-1 left-0 h-px bg-accent transition-all duration-300 w-0 group-hover:w-full {{ request()->routeIs('home') ? 'w-full' : '' }}"></span>
                    </a>

                    <a href="{{ route('about') }}"
                       class="relative font-mono text-sm text-gray-400 hover:text-accent transition-colors duration-200 group {{ request()->routeIs('about') ? 'nav-active' : '' }}">
                        About
                        <span class="absolute -bottom-1 left-0 h-px bg-accent transition-all duration-300 w-0 group-hover:w-full {{ request()->routeIs('about') ? 'w-full' : '' }}"></span>
                    </a>

                    <a href="{{ route('projects') }}"
                       class="relative font-mono text-sm text-gray-400 hover:text-accent transition-colors duration-200 group {{ request()->routeIs('projects') ? 'nav-active' : '' }}">
                        Projects
                        <span class="absolute -bottom-1 left-0 h-px bg-accent transition-all duration-300 w-0 group-hover:w-full {{ request()->routeIs('projects') ? 'w-full' : '' }}"></span>
                    </a>

                    <a href="{{ route('skills') }}"
                       class="relative font-mono text-sm text-gray-400 hover:text-accent transition-colors duration-200 group {{ request()->routeIs('skills') ? 'nav-active' : '' }}">
                        Skills
                        <span class="absolute -bottom-1 left-0 h-px bg-accent transition-all duration-300 w-0 group-hover:w-full {{ request()->routeIs('skills') ? 'w-full' : '' }}"></span>
                    </a>

                    <a href="{{ route('contact') }}"
                       class="relative font-mono text-sm text-gray-400 hover:text-accent transition-colors duration-200 group {{ request()->routeIs('contact') ? 'nav-active' : '' }}">
                        Contact
                        <span class="absolute -bottom-1 left-0 h-px bg-accent transition-all duration-300 w-0 group-hover:w-full {{ request()->routeIs('contact') ? 'w-full' : '' }}"></span>
                    </a>

                    <a href="{{ route('contact') }}"
                       class="font-mono text-sm border border-accent text-accent px-4 py-2 rounded hover:bg-accent hover:text-dark transition-all duration-200">
                        Hire Me
                    </a>
                </div>

                {{-- Mobile Menu Button --}}
                <button id="mobile-toggle" class="md:hidden text-gray-400 hover:text-accent transition-colors" aria-label="Toggle menu">
                    <svg id="icon-menu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile Nav Menu --}}
            <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4 border-t border-border pt-4">
                <a href="{{ route('home') }}"
                   class="block font-mono text-sm text-gray-400 hover:text-accent py-2 transition-colors {{ request()->routeIs('home') ? 'text-accent' : '' }}">
                    Home
                </a>
                <a href="{{ route('about') }}"
                   class="block font-mono text-sm text-gray-400 hover:text-accent py-2 transition-colors {{ request()->routeIs('about') ? 'text-accent' : '' }}">
                    About
                </a>
                <a href="{{ route('projects') }}"
                   class="block font-mono text-sm text-gray-400 hover:text-accent py-2 transition-colors {{ request()->routeIs('projects') ? 'text-accent' : '' }}">
                    Projects
                </a>
                <a href="{{ route('skills') }}"
                   class="block font-mono text-sm text-gray-400 hover:text-accent py-2 transition-colors {{ request()->routeIs('skills') ? 'text-accent' : '' }}">
                    Skills
                </a>
                <a href="{{ route('contact') }}"
                   class="block font-mono text-sm text-gray-400 hover:text-accent py-2 transition-colors {{ request()->routeIs('contact') ? 'text-accent' : '' }}">
                    Contact
                </a>
                <a href="{{ route('contact') }}"
                   class="inline-block mt-3 font-mono text-sm border border-accent text-accent px-4 py-2 rounded">
                    Hire Me
                </a>
            </div>
        </div>
    </nav>

    {{-- ========== MAIN CONTENT ========== --}}
    <main class="relative z-10">
        @yield('content')
    </main>

    {{-- ========== FOOTER ========== --}}
    <footer class="relative z-10 border-t border-border mt-20">
        <div class="max-w-6xl mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                {{-- Brand --}}
                <div>
                    <a href="{{ route('home') }}" class="flex items-center">
                        <img src="{{ asset('images/logo.png') }}" alt="Ar-jay Molina Logo" class="h-10 w-auto">
                    </a>
                    <p class="text-gray-400 text-sm mt-3 leading-relaxed">
                        Full Stack Laravel Developer building modern, scalable web applications.
                    </p>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h4 class="font-mono text-accent text-sm mb-4">Quick Links</h4>
                    <div class="flex flex-col gap-2">
                        <a href="{{ route('home') }}"     class="text-gray-400 text-sm hover:text-accent transition-colors">Home</a>
                        <a href="{{ route('about') }}"    class="text-gray-400 text-sm hover:text-accent transition-colors">About</a>
                        <a href="{{ route('projects') }}" class="text-gray-400 text-sm hover:text-accent transition-colors">Projects</a>
                        <a href="{{ route('skills') }}"   class="text-gray-400 text-sm hover:text-accent transition-colors">Skills</a>
                        <a href="{{ route('contact') }}"  class="text-gray-400 text-sm hover:text-accent transition-colors">Contact</a>
                    </div>
                </div>

                {{-- Social Links --}}
                <div>
                    <h4 class="font-mono text-accent text-sm mb-4">Connect</h4>
                    <div class="flex flex-col gap-2">
                        <a href="https://github.com/finnoctavia" target="_blank"
                           class="flex items-center gap-2 text-gray-400 text-sm hover:text-accent transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/>
                            </svg>
                            GitHub
                        </a>
                        <a href="https://linkedin.com/in/finnoctavia" target="_blank"
                           class="flex items-center gap-2 text-gray-400 text-sm hover:text-accent transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                            LinkedIn
                        </a>
                        <a href="/cdn-cgi/l/email-protection#2046494e4e4f43544156494111101060474d41494c0e434f4d" class="flex items-center gap-2 text-gray-400 text-sm hover:text-accent transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span class="__cf_email__" data-cfemail="81e7e8efefeee2f5e0f7e8e0b0b1b1c1e6ece0e8edafe2eeec">[email&#160;protected]</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Bottom Bar --}}
            <div class="mt-10 pt-6 border-t border-border flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="font-mono text-xs text-gray-500">
                    &copy; {{ date('Y') }} Ar-jay Molina. Built with
                    <span class="text-accent">Laravel</span> &
                    <span class="text-accent">TailwindCSS</span>
                </p>
                <p class="font-mono text-xs text-gray-500">
                    Designed &amp; Developed with <span class="text-red-400">♥</span> by Ar-jay Molina
                </p>
            </div>
        </div>
    </footer>

    {{-- ========== GLOBAL JAVASCRIPT ========== --}}
    <script>
        // ----- Navbar scroll effect -----
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                navbar.style.background = 'rgba(10,10,15,0.95)';
                navbar.style.backdropFilter = 'blur(20px)';
                navbar.style.borderBottom = '1px solid #1E1E2E';
            } else {
                navbar.style.background = 'transparent';
                navbar.style.backdropFilter = 'none';
                navbar.style.borderBottom = 'none';
            }
        });

        // ----- Mobile menu toggle -----
        const toggle     = document.getElementById('mobile-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const iconMenu   = document.getElementById('icon-menu');
        const iconClose  = document.getElementById('icon-close');
        toggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            iconMenu.classList.toggle('hidden');
            iconClose.classList.toggle('hidden');
        });

        // ----- Scroll reveal -----
        const revealEls = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
        }, { threshold: 0.05 });
        revealEls.forEach(el => observer.observe(el));

        // Trigger elements already visible on page load
        setTimeout(() => {
            revealEls.forEach(el => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight) {
                    el.classList.add('visible');
                }
            });
        }, 100);

        // ----- Skill bar animation -----
        const skillBars = document.querySelectorAll('.skill-fill');
        const barObserver = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.style.width = e.target.dataset.width + '%';
                }
            });
        }, { threshold: 0.3 });
        skillBars.forEach(bar => barObserver.observe(bar));
    </script>

    @stack('scripts')
</body>
</html>
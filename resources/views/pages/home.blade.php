@extends('layouts.app')
@section('title', 'Ar-jay Molina | Full Stack Laravel Developer')

@section('content')

{{-- ================================================================
     HERO SECTION
================================================================ --}}
<section class="min-h-screen flex items-center justify-center relative overflow-hidden pt-20">

    {{-- Background glow blobs --}}
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-accent opacity-5 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-1/4 right-1/4 w-72 h-72 bg-blue-500 opacity-5 rounded-full blur-3xl animate-float" style="animation-delay:1.5s"></div>

    <div class="max-w-6xl mx-auto px-6 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Text Content --}}
            <div class="space-y-6">
                <p class="font-mono text-accent text-sm animate-fade-up" style="animation-delay:0.1s">
                    Hi, my name is
                </p>

                <h1 class="font-mono text-5xl md:text-7xl font-bold text-white animate-fade-up leading-tight"
                    style="animation-delay:0.2s">
                    Ar-jay<br>
                    <span class="gradient-text">Molina.</span>
                </h1>

                <h2 class="font-mono text-2xl md:text-3xl text-gray-400 animate-fade-up" style="animation-delay:0.3s">
                    I build
                    <span id="typewriter" class="text-accent cursor"></span>
                </h2>

                <p class="text-gray-400 text-lg leading-relaxed max-w-lg animate-fade-up" style="animation-delay:0.4s">
                    Full Stack Developer specializing in <span class="text-white font-medium">Laravel</span>,
                    <span class="text-white font-medium">PHP</span>, and modern web technologies.
                    I craft clean, scalable, and user-friendly web applications.
                </p>

                {{-- CTA Buttons --}}
                <div class="flex flex-wrap gap-4 animate-fade-up" style="animation-delay:0.5s">
                    <a href="{{ route('projects') }}"
                       class="font-mono text-sm bg-accent text-dark px-6 py-3 rounded font-bold hover:bg-white transition-all duration-200 hover:scale-105">
                        View My Work →
                    </a>
                    <a href="{{ route('contact') }}"
                       class="font-mono text-sm border border-accent text-accent px-6 py-3 rounded hover:bg-accent hover:text-dark transition-all duration-200">
                        Get In Touch
                    </a>
                    <a href="/resume.pdf" download
                       class="font-mono text-sm border border-gray-600 text-gray-400 px-6 py-3 rounded hover:border-accent hover:text-accent transition-all duration-200">
                        Download CV
                    </a>
                </div>

                {{-- Stats --}}
                <div class="flex gap-8 pt-4 animate-fade-up" style="animation-delay:0.6s">
                    <div>
                        <div class="font-mono text-3xl font-bold text-accent">3+</div>
                        <div class="text-gray-500 text-sm">Years Experience</div>
                    </div>
                    <div class="w-px bg-border"></div>
                    <div>
                        <div class="font-mono text-3xl font-bold text-accent">20+</div>
                        <div class="text-gray-500 text-sm">Projects Done</div>
                    </div>
                    <div class="w-px bg-border"></div>
                    <div>
                        <div class="font-mono text-3xl font-bold text-accent">15+</div>
                        <div class="text-gray-500 text-sm">Happy Clients</div>
                    </div>
                </div>
            </div>

            {{-- Profile Image / Code Block --}}
            <div class="flex justify-center animate-fade-in" style="animation-delay:0.4s">
                <div class="relative">
                    {{-- Code window decoration --}}
                    <div class="bg-card border border-border rounded-2xl p-6 font-mono text-sm w-80 glow-border">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                            <span class="ml-2 text-gray-500 text-xs">developer.php</span>
                        </div>
                        <div class="space-y-1 text-xs leading-relaxed">
                            <div><span class="text-purple-400">class</span> <span class="text-yellow-300">Developer</span></div>
                            <div class="pl-4"><span class="text-gray-500">// Properties</span></div>
                            <div class="pl-4"><span class="text-blue-400">public</span> <span class="text-orange-300">$name</span> = <span class="text-green-300">'Ar-jay Molina'</span>;</div>
                            <div class="pl-4"><span class="text-blue-400">public</span> <span class="text-orange-300">$role</span> = <span class="text-green-300">'Full Stack Dev'</span>;</div>
                            <div class="pl-4"><span class="text-blue-400">public</span> <span class="text-orange-300">$stack</span> = [</div>
                            <div class="pl-8"><span class="text-green-300">'Laravel'</span>, <span class="text-green-300">'PHP'</span>,</div>
                            <div class="pl-8"><span class="text-green-300">'MySQL'</span>, <span class="text-green-300">'TailwindCSS'</span>,</div>
                            <div class="pl-4">];</div>
                            <div class="mt-2"><span class="text-purple-400">function</span> <span class="text-yellow-300">getStatus</span>()</div>
                            <div class="pl-4"><span class="text-purple-400">return</span> <span class="text-green-300">'Available for work'</span>;</div>
                            <div class="mt-2 flex items-center gap-1">
                                <div class="w-2 h-2 rounded-full bg-accent animate-pulse"></div>
                                <span class="text-accent text-xs">Available for hire</span>
                            </div>
                        </div>
                    </div>

                    {{-- Floating badges --}}
                    <div class="absolute -top-4 -right-4 bg-card border border-border rounded-lg px-3 py-1 font-mono text-xs text-accent animate-float">
                        Laravel 11
                    </div>
                    <div class="absolute -bottom-4 -left-4 bg-card border border-border rounded-lg px-3 py-1 font-mono text-xs text-blue-400 animate-float" style="animation-delay:0.8s">
                        PHP 8.3
                    </div>
                </div>
            </div>
        </div>

        {{-- Scroll indicator --}}
        <div class="flex justify-center mt-20 animate-bounce">
            <div class="flex flex-col items-center gap-2 text-gray-600">
                <span class="font-mono text-xs">scroll down</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>
    </div>
</section>

{{-- ================================================================
     FEATURED PROJECTS PREVIEW
================================================================ --}}
<section class="py-20 px-6">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12 reveal">
            <p class="font-mono text-accent text-sm mb-2">Portfolio</p>
            <h2 class="font-mono text-4xl font-bold text-white">Featured Projects</h2>
            <div class="w-16 h-px bg-accent mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $featured = [
                    ['title'=>'E-Commerce Platform', 'desc'=>'Full-stack online store with payments and admin dashboard.',
                     'tech'=>['Laravel','MySQL','Stripe'], 'color'=>'from-purple-500/10 to-pink-500/10'],
                    ['title'=>'Task Manager App',    'desc'=>'Real-time productivity app with team collaboration.',
                     'tech'=>['Laravel','Vue.js','Pusher'], 'color'=>'from-blue-500/10 to-cyan-500/10'],
                    ['title'=>'REST API Service',    'desc'=>'Scalable API with JWT auth and Swagger docs.',
                     'tech'=>['Laravel','JWT','MySQL'], 'color'=>'from-green-500/10 to-teal-500/10'],
                ];
            @endphp
            @foreach($featured as $i => $p)
            <div class="reveal project-card bg-card border border-border rounded-2xl p-6 bg-gradient-to-br {{ $p['color'] }}"
                 style="animation-delay:{{ $i * 0.15 }}s">
                <div class="font-mono text-accent text-xs mb-3">0{{ $i + 1 }}</div>
                <h3 class="font-mono text-lg font-bold text-white mb-2">{{ $p['title'] }}</h3>
                <p class="text-gray-400 text-sm leading-relaxed mb-4">{{ $p['desc'] }}</p>
                <div class="flex flex-wrap gap-2">
                    @foreach($p['tech'] as $t)
                        <span class="font-mono text-xs text-accent border border-accent/30 px-2 py-1 rounded">{{ $t }}</span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-10 reveal">
            <a href="{{ route('projects') }}"
               class="font-mono text-sm border border-accent text-accent px-8 py-3 rounded hover:bg-accent hover:text-dark transition-all duration-200">
                View All Projects →
            </a>
        </div>
    </div>
</section>

{{-- ================================================================
     QUICK ABOUT STRIP
================================================================ --}}
<section class="py-20 px-6 border-y border-border">
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="reveal">
                <p class="font-mono text-accent text-sm mb-2">About Me</p>
                <h2 class="font-mono text-3xl font-bold text-white mb-4">Passionate about clean code &amp; great UX</h2>
                <p class="text-gray-400 leading-relaxed mb-6">
                    I'm a full stack developer based in Nueva Ecija, Philippines, with a passion for building performant,
                    accessible web applications. I love turning complex problems into simple, elegant solutions.
                </p>
                <a href="{{ route('about') }}"
                   class="font-mono text-sm text-accent hover:underline">
                    More about me →
                </a>
            </div>
            <div class="grid grid-cols-2 gap-4 reveal">
                @php
                    $facts = [
                        ['icon'=>'🚀','title'=>'Performance First','desc'=>'Writing fast, optimized code'],
                        ['icon'=>'🎨','title'=>'Clean Design','desc'=>'User experience matters'],
                        ['icon'=>'🔒','title'=>'Security','desc'=>'Secure by default practices'],
                        ['icon'=>'📱','title'=>'Responsive','desc'=>'Works on every device'],
                    ];
                @endphp
                @foreach($facts as $f)
                <div class="bg-card border border-border rounded-xl p-4">
                    <div class="text-2xl mb-2">{{ $f['icon'] }}</div>
                    <div class="font-mono text-sm font-bold text-white">{{ $f['title'] }}</div>
                    <div class="text-gray-500 text-xs mt-1">{{ $f['desc'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
// Typewriter effect
const words = ['web applications.', 'Laravel APIs.', 'clean code.', 'great UX.', 'solutions.'];
let wordIndex = 0, charIndex = 0, deleting = false;
const el = document.getElementById('typewriter');

function type() {
    const word = words[wordIndex];
    el.textContent = deleting ? word.substring(0, charIndex--) : word.substring(0, charIndex++);
    let speed = deleting ? 60 : 100;
    if (!deleting && charIndex === word.length + 1) { speed = 1800; deleting = true; }
    if (deleting && charIndex === 0) { deleting = false; wordIndex = (wordIndex + 1) % words.length; speed = 300; }
    setTimeout(type, speed);
}
type();
</script>
@endpush
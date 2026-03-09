@extends('layouts.app')
@section('title', 'About | Ar-jay Molina')

@section('content')
<div class="pt-32 pb-20 px-6">
    <div class="max-w-6xl mx-auto">

        {{-- Page Header --}}
        <div class="mb-16 reveal">
            <p class="font-mono text-accent text-sm mb-2">About Me</p>
            <h1 class="font-mono text-5xl font-bold text-white mb-4">Who I Am</h1>
            <div class="w-16 h-px bg-accent"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">

            {{-- Profile Column --}}
            <div class="reveal">
                {{-- Profile image placeholder --}}
                <div class="relative w-72 h-72 mb-8">
                    <div class="w-full h-full rounded-2xl bg-gradient-to-br from-accent/20 to-blue-500/20 border border-border flex items-center justify-center">
                        <span class="text-8xl">👨‍💻</span>
                    </div>
                    {{-- Decorative border --}}
                    <div class="absolute -bottom-3 -right-3 w-full h-full border-2 border-accent rounded-2xl -z-10"></div>
                </div>

                {{-- Quick Info Card --}}
                <div class="bg-card border border-border rounded-2xl p-6 font-mono text-sm space-y-3">
                    <div class="flex items-center gap-3">
                        <span class="text-accent">📍</span>
                        <span class="text-gray-400">Location: <span class="text-white">Nueva Ecija, Philippines</span></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-accent">💼</span>
                        <span class="text-gray-400">Role: <span class="text-white">Full Stack Developer</span></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-accent">🎓</span>
                        <span class="text-gray-400">Degree: <span class="text-white">BSc Computer Science</span></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-accent">✉️</span>
                        <span class="text-gray-400">Email: <span class="text-white">finnoctavia100@gmail.com</span></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-green-400">●</span>
                        <span class="text-gray-400">Status: <span class="text-green-400">Available for work</span></span>
                    </div>
                </div>
            </div>

            {{-- Bio Column --}}
            <div class="space-y-6 reveal" style="animation-delay:0.2s">
                <div>
                    <h2 class="font-mono text-2xl font-bold text-white mb-4">
                        Hello! I'm <span class="gradient-text">Ar-jay Molina</span> 👋
                    </h2>
                    <div class="space-y-4 text-gray-400 leading-relaxed">
                        <p>
                            I'm a passionate Full Stack Developer with <strong class="text-white">3+ years of experience</strong>
                            building modern web applications. I specialize in <strong class="text-accent">Laravel</strong>,
                            <strong class="text-accent">PHP</strong>, and crafting elegant UI experiences with
                            <strong class="text-accent">TailwindCSS</strong>.
                        </p>
                        <p>
                            My journey into programming started when I built my first website at age 16.
                            Since then, I've been obsessed with writing clean, efficient, and maintainable code.
                            I believe great software is not just functional — it's a pleasure to use.
                        </p>
                        <p>
                            When I'm not coding, you'll find me exploring the latest dev tools, contributing to
                            open-source projects, or writing about web development on my blog.
                        </p>
                    </div>
                </div>

                {{-- What I do --}}
                <div>
                    <h3 class="font-mono text-lg font-bold text-white mb-4">What I Do</h3>
                    <div class="space-y-3">
                        @php
                            $services = [
                                ['icon'=>'🔧','title'=>'Backend Development','desc'=>'Building robust APIs and server-side logic with Laravel & PHP'],
                                ['icon'=>'🎨','title'=>'Frontend Development','desc'=>'Creating beautiful UIs with HTML, CSS, JavaScript & TailwindCSS'],
                                ['icon'=>'🗄️','title'=>'Database Design',    'desc'=>'Designing efficient MySQL schemas and writing optimized queries'],
                                ['icon'=>'🚀','title'=>'Deployment & DevOps', 'desc'=>'Deploying apps on Linux servers with CI/CD pipelines'],
                            ];
                        @endphp
                        @foreach($services as $s)
                        <div class="flex items-start gap-4 bg-card border border-border rounded-xl p-4">
                            <span class="text-2xl">{{ $s['icon'] }}</span>
                            <div>
                                <div class="font-mono text-sm font-bold text-white">{{ $s['title'] }}</div>
                                <div class="text-gray-500 text-sm mt-1">{{ $s['desc'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- CTA --}}
                <div class="flex gap-4 pt-2">
                    <a href="/resume.pdf" download
                       class="font-mono text-sm bg-accent text-dark px-6 py-3 rounded font-bold hover:bg-white transition-all duration-200">
                        Download CV
                    </a>
                    <a href="{{ route('contact') }}"
                       class="font-mono text-sm border border-accent text-accent px-6 py-3 rounded hover:bg-accent hover:text-dark transition-all duration-200">
                        Contact Me
                    </a>
                </div>
            </div>
        </div>

        {{-- Timeline --}}
        <div class="mt-24">
            <div class="text-center mb-12 reveal">
                <h2 class="font-mono text-3xl font-bold text-white">My Journey</h2>
                <div class="w-16 h-px bg-accent mx-auto mt-4"></div>
            </div>
            <div class="relative">
                {{-- Timeline line --}}
                <div class="absolute left-1/2 top-0 bottom-0 w-px bg-border transform -translate-x-1/2 hidden md:block"></div>
                <div class="space-y-8">
                    @php
                        $timeline = [
                            ['year'=>'2024','title'=>'Senior Developer','org'=>'Tech Company','desc'=>'Leading development of large-scale Laravel applications.','side'=>'left'],
                            ['year'=>'2022','title'=>'Full Stack Developer','org'=>'Startup Inc.','desc'=>'Built and maintained multiple client web applications.','side'=>'right'],
                            ['year'=>'2021','title'=>'BSc Computer Science','org'=>'University Name','desc'=>'Graduated with First Class Honours in Computer Science.','side'=>'left'],
                            ['year'=>'2020','title'=>'Junior Developer','org'=>'Freelance','desc'=>'Started freelancing, built 10+ websites for local businesses.','side'=>'right'],
                        ];
                    @endphp
                    @foreach($timeline as $i => $t)
                    <div class="reveal flex flex-col md:flex-row gap-4 items-center
                                {{ $t['side'] === 'right' ? 'md:flex-row-reverse' : '' }}"
                         style="animation-delay:{{ $i * 0.15 }}s">
                        <div class="md:w-1/2 {{ $t['side'] === 'right' ? 'md:pl-8' : 'md:pr-8 md:text-right' }}">
                            <div class="bg-card border border-border rounded-2xl p-6">
                                <div class="font-mono text-accent text-xs mb-1">{{ $t['year'] }}</div>
                                <div class="font-mono text-lg font-bold text-white">{{ $t['title'] }}</div>
                                <div class="font-mono text-sm text-gray-400 mb-2">{{ $t['org'] }}</div>
                                <p class="text-gray-400 text-sm">{{ $t['desc'] }}</p>
                            </div>
                        </div>
                        <div class="w-4 h-4 rounded-full bg-accent border-4 border-dark z-10 shrink-0"></div>
                        <div class="md:w-1/2"></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
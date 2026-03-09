@extends('layouts.app')
@section('title', 'Skills | Ar-jay Molina')

@section('content')
<div class="pt-32 pb-20 px-6">
    <div class="max-w-6xl mx-auto">

        {{-- Page Header --}}
        <div class="mb-16 reveal">
            <p class="font-mono text-accent text-sm mb-2">Expertise</p>
            <h1 class="font-mono text-5xl font-bold text-white mb-4">Skills</h1>
            <div class="w-16 h-px bg-accent mb-6"></div>
            <p class="text-gray-400 max-w-xl leading-relaxed">
                Technologies and tools I've worked with. I'm always learning something new.
            </p>
        </div>

        {{-- Skills by Category --}}
        @foreach($skills as $category => $categorySkills)
        <div class="mb-16 reveal">
            <h2 class="font-mono text-xl font-bold text-white mb-8 flex items-center gap-3">
                @if($category === 'Frontend')  <span class="text-accent">🎨</span>
                @elseif($category === 'Backend') <span class="text-accent">⚙️</span>
                @else                           <span class="text-accent">🔧</span>
                @endif
                {{ $category }}
                <span class="text-gray-600 text-sm font-normal font-sans">/ {{ count($categorySkills) }} technologies</span>
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($categorySkills as $i => $skill)
                <div class="bg-card border border-border rounded-2xl p-5 hover:border-accent/50 transition-colors duration-300"
                     style="animation-delay:{{ $i * 0.08 }}s">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl">{{ $skill['icon'] }}</span>
                            <span class="font-mono text-sm font-bold text-white">{{ $skill['name'] }}</span>
                        </div>
                        <span class="font-mono text-xs text-accent">{{ $skill['level'] }}%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-fill" data-width="{{ $skill['level'] }}"></div>
                    </div>
                    <div class="mt-2 text-xs text-gray-500 font-mono">
                        @if($skill['level'] >= 90) Expert
                        @elseif($skill['level'] >= 75) Advanced
                        @elseif($skill['level'] >= 60) Intermediate
                        @else Beginner
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        {{-- Technologies Grid (logos/badges) --}}
        <div class="mt-8 reveal">
            <h2 class="font-mono text-xl font-bold text-white mb-8 text-center">Tech Stack at a Glance</h2>
            <div class="flex flex-wrap justify-center gap-3">
                @php
                    $techBadges = [
                        ['name'=>'PHP 8.3',      'color'=>'border-purple-400/50 text-purple-400'],
                        ['name'=>'Laravel 11',   'color'=>'border-red-400/50 text-red-400'],
                        ['name'=>'MySQL 8',      'color'=>'border-blue-400/50 text-blue-400'],
                        ['name'=>'TailwindCSS',  'color'=>'border-cyan-400/50 text-cyan-400'],
                        ['name'=>'JavaScript',   'color'=>'border-yellow-400/50 text-yellow-400'],
                        ['name'=>'Vue.js',       'color'=>'border-green-400/50 text-green-400'],
                        ['name'=>'Git',          'color'=>'border-orange-400/50 text-orange-400'],
                        ['name'=>'Docker',       'color'=>'border-blue-300/50 text-blue-300'],
                        ['name'=>'Linux',        'color'=>'border-gray-400/50 text-gray-400'],
                        ['name'=>'REST APIs',    'color'=>'border-pink-400/50 text-pink-400'],
                        ['name'=>'Composer',     'color'=>'border-yellow-600/50 text-yellow-600'],
                        ['name'=>'NPM',          'color'=>'border-red-300/50 text-red-300'],
                    ];
                @endphp
                @foreach($techBadges as $badge)
                    <div class="font-mono text-sm border rounded-full px-4 py-2 bg-card {{ $badge['color'] }} hover:scale-105 transition-transform duration-200">
                        {{ $badge['name'] }}
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Currently Learning --}}
        <div class="mt-16 bg-card border border-border rounded-2xl p-8 reveal">
            <h2 class="font-mono text-lg font-bold text-white mb-6 flex items-center gap-2">
                <span class="text-accent">📚</span> Currently Learning
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @php
                    $learning = [
                        ['name'=>'React.js',    'desc'=>'Building component-based UIs', 'progress'=>35],
                        ['name'=>'TypeScript',  'desc'=>'Type-safe JavaScript',         'progress'=>50],
                        ['name'=>'AWS',         'desc'=>'Cloud infrastructure & deploy', 'progress'=>25],
                    ];
                @endphp
                @foreach($learning as $item)
                <div class="border border-dashed border-accent/30 rounded-xl p-4">
                    <div class="font-mono text-sm font-bold text-accent mb-1">{{ $item['name'] }}</div>
                    <div class="text-gray-500 text-xs mb-3">{{ $item['desc'] }}</div>
                    <div class="skill-bar">
                        <div class="skill-fill bg-gradient-to-r from-accent/50 to-blue-400/50"
                             data-width="{{ $item['progress'] }}"
                             style="background: linear-gradient(90deg, rgba(0,255,148,0.5), rgba(0,212,255,0.5))"></div>
                    </div>
                    <div class="text-right font-mono text-xs text-gray-600 mt-1">{{ $item['progress'] }}% progress</div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection
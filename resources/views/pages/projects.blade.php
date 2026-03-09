@extends('layouts.app')
@section('title', 'Projects | Ar-jay Molina')

@section('content')
<div class="pt-32 pb-20 px-6">
    <div class="max-w-6xl mx-auto">

        {{-- Page Header --}}
        <div class="mb-16 reveal">
            <p class="font-mono text-accent text-sm mb-2">My Work</p>
            <h1 class="font-mono text-5xl font-bold text-white mb-4">Projects</h1>
            <div class="w-16 h-px bg-accent mb-6"></div>
            <p class="text-gray-400 max-w-xl leading-relaxed">
                A collection of things I've built — from full-stack web apps to APIs.
                Each project reflects my passion for clean code and great user experience.
            </p>
        </div>

        {{-- Project Filter Tabs --}}
        <div class="flex flex-wrap gap-3 mb-12 reveal">
            @php
                $filters = ['All', 'Laravel', 'JavaScript', 'API', 'Full Stack'];
            @endphp
            @foreach($filters as $i => $f)
            <button onclick="filterProjects('{{ $f }}')"
                    class="filter-btn font-mono text-xs px-4 py-2 rounded border transition-all duration-200
                           {{ $i === 0 ? 'border-accent bg-accent text-dark' : 'border-border text-gray-400 hover:border-accent hover:text-accent' }}"
                    data-filter="{{ $f }}">
                {{ $f }}
            </button>
            @endforeach
        </div>

        {{-- Projects Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $i => $project)
            <div class="project-card reveal bg-card border border-border rounded-2xl overflow-hidden
                        project-item" data-tech="{{ implode(' ', $project['tech']) }}"
                 style="animation-delay:{{ ($i % 3) * 0.1 }}s">

                {{-- Project Image --}}
                <div class="relative h-48 bg-gradient-to-br from-accent/10 to-blue-500/10 overflow-hidden">
                    @if(file_exists(public_path($project['image'])))
                        <img src="/{{ $project['image'] }}" alt="{{ $project['title'] }}"
                             class="w-full h-full object-cover">
                    @else
                        {{-- Placeholder when no image --}}
                        <div class="w-full h-full flex items-center justify-center">
                            <div class="text-center">
                                <div class="text-4xl mb-2">🚀</div>
                                <div class="font-mono text-xs text-gray-500">{{ $project['title'] }}</div>
                            </div>
                        </div>
                    @endif

                    {{-- Hover overlay --}}
                    <div class="absolute inset-0 bg-dark/80 opacity-0 hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-4">
                        <a href="{{ $project['github'] }}" target="_blank"
                           class="font-mono text-xs border border-accent text-accent px-4 py-2 rounded hover:bg-accent hover:text-dark transition-all">
                            GitHub
                        </a>
                        <a href="{{ $project['demo'] }}" target="_blank"
                           class="font-mono text-xs bg-accent text-dark px-4 py-2 rounded hover:bg-white transition-all font-bold">
                            Live Demo
                        </a>
                    </div>
                </div>

                {{-- Project Info --}}
                <div class="p-6">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="font-mono text-lg font-bold text-white leading-tight">{{ $project['title'] }}</h3>
                        <div class="flex gap-2 ml-3 shrink-0">
                            <a href="{{ $project['github'] }}" target="_blank"
                               class="text-gray-500 hover:text-accent transition-colors" title="GitHub">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/>
                                </svg>
                            </a>
                            <a href="{{ $project['demo'] }}" target="_blank"
                               class="text-gray-500 hover:text-accent transition-colors" title="Live Demo">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <p class="text-gray-400 text-sm leading-relaxed mb-4">{{ $project['description'] }}</p>

                    {{-- Tech Stack --}}
                    <div class="flex flex-wrap gap-2">
                        @foreach($project['tech'] as $tech)
                            <span class="font-mono text-xs text-accent bg-accent/10 border border-accent/20 px-2 py-1 rounded">
                                {{ $tech }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- GitHub CTA --}}
        <div class="mt-16 text-center reveal">
            <div class="bg-card border border-border rounded-2xl p-8 inline-block">
                <p class="text-gray-400 mb-4">Want to see more of my work?</p>
                <a href="https://github.com/finnoctavia" target="_blank"
                   class="font-mono text-sm bg-accent text-dark px-8 py-3 rounded font-bold hover:bg-white transition-all duration-200 inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/>
                    </svg>
                    Visit My GitHub
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function filterProjects(filter) {
    // Update button styles
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('border-accent', 'bg-accent', 'text-dark');
        btn.classList.add('border-border', 'text-gray-400');
    });
    document.querySelector(`[data-filter="${filter}"]`).classList.add('border-accent', 'bg-accent', 'text-dark');
    document.querySelector(`[data-filter="${filter}"]`).classList.remove('border-border', 'text-gray-400');

    // Filter project cards
    document.querySelectorAll('.project-item').forEach(card => {
        if (filter === 'All' || card.dataset.tech.includes(filter)) {
            card.style.display = 'block';
            card.style.animation = 'fadeUp 0.4s ease forwards';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>
@endpush
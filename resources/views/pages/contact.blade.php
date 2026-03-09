@extends('layouts.app')
@section('title', 'Contact | Ar-jay Molina')

@section('content')
<div class="pt-32 pb-20 px-6">
    <div class="max-w-6xl mx-auto">

        {{-- Page Header --}}
        <div class="mb-16 reveal">
            <p class="font-mono text-accent text-sm mb-2">Contact</p>
            <h1 class="font-mono text-5xl font-bold text-white mb-4">Get In Touch</h1>
            <div class="w-16 h-px bg-accent mb-6"></div>
            <p class="text-gray-400 max-w-xl leading-relaxed">
                Have a project in mind? Want to work together? Or just want to say hello?
                My inbox is always open — I'll try my best to get back to you!
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">

            {{-- Contact Info --}}
            <div class="lg:col-span-2 space-y-6 reveal">
                <h2 class="font-mono text-xl font-bold text-white">Let's Talk</h2>

                {{-- Contact Details --}}
                <div class="space-y-4">
                    @php
                        $contactInfo = [
                            ['icon'=>'✉️', 'label'=>'Email',    'value'=>'finnoctavia100@gmail.com',       'href'=>'mailto:finnoctavia100@gmail.com'],
                            ['icon'=>'📍', 'label'=>'Location', 'value'=>'Nueva Ecija, Philippines',   'href'=>null],
                            ['icon'=>'💼', 'label'=>'LinkedIn', 'value'=>'linkedin.com/in/finnoctavia',  'href'=>'https://linkedin.com/in/finnoctavia'],
                            ['icon'=>'🐙', 'label'=>'GitHub',   'value'=>'github.com/finnoctavia', 'href'=>'https://github.com/finnoctavia'],
                        ];
                    @endphp
                    @foreach($contactInfo as $info)
                    <div class="flex items-center gap-4 bg-card border border-border rounded-xl p-4">
                        <span class="text-2xl">{{ $info['icon'] }}</span>
                        <div>
                            <div class="font-mono text-xs text-gray-500">{{ $info['label'] }}</div>
                            @if($info['href'])
                                <a href="{{ $info['href'] }}" class="text-sm text-white hover:text-accent transition-colors">
                                    {{ $info['value'] }}
                                </a>
                            @else
                                <div class="text-sm text-white">{{ $info['value'] }}</div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Availability --}}
                <div class="bg-card border border-border rounded-2xl p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                        <span class="font-mono text-sm text-green-400">Available for work</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        I'm currently open to <strong class="text-white">freelance projects</strong> and
                        <strong class="text-white">full-time roles</strong>. Response time is typically within 24 hours.
                    </p>
                </div>

                {{-- Social Links --}}
                <div>
                    <h3 class="font-mono text-sm text-gray-400 mb-4">Find me on</h3>
                    <div class="flex gap-3">
                        @php
                            $social = [
                                ['name'=>'GitHub',   'href'=>'https://github.com/finnoctavia',     'color'=>'hover:border-gray-400 hover:text-gray-400'],
                                ['name'=>'LinkedIn', 'href'=>'https://linkedin.com/in/finnoctavia','color'=>'hover:border-blue-400 hover:text-blue-400'],
                                ['name'=>'Twitter',  'href'=>'https://twitter.com/finnoctavia',    'color'=>'hover:border-sky-400 hover:text-sky-400'],
                            ];
                        @endphp
                        @foreach($social as $s)
                        <a href="{{ $s['href'] }}" target="_blank"
                           class="font-mono text-xs border border-border text-gray-500 px-4 py-2 rounded transition-all duration-200 {{ $s['color'] }}">
                            {{ $s['name'] }}
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-3 reveal" style="animation-delay:0.2s">

                {{-- Success Message --}}
                @if(session('success'))
                <div class="bg-green-400/10 border border-green-400/30 rounded-xl p-4 mb-6 font-mono text-sm text-green-400">
                    {{ session('success') }}
                </div>
                @endif

                {{-- Validation Errors --}}
                @if($errors->any())
                <div class="bg-red-400/10 border border-red-400/30 rounded-xl p-4 mb-6">
                    <ul class="font-mono text-xs text-red-400 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>⚠️ {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST"
                      class="bg-card border border-border rounded-2xl p-8 space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Name --}}
                        <div>
                            <label class="block font-mono text-xs text-gray-400 mb-2" for="name">
                                Your Name <span class="text-accent">*</span>
                            </label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   placeholder="John Doe"
                                   class="w-full bg-dark border rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600
                                          font-mono focus:outline-none focus:border-accent transition-colors duration-200
                                          {{ $errors->has('name') ? 'border-red-400' : 'border-border' }}">
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block font-mono text-xs text-gray-400 mb-2" for="email">
                                Email Address <span class="text-accent">*</span>
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   placeholder="john@example.com"
                                   class="w-full bg-dark border rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600
                                          font-mono focus:outline-none focus:border-accent transition-colors duration-200
                                          {{ $errors->has('email') ? 'border-red-400' : 'border-border' }}">
                        </div>
                    </div>

                    {{-- Subject --}}
                    <div>
                        <label class="block font-mono text-xs text-gray-400 mb-2" for="subject">
                            Subject <span class="text-accent">*</span>
                        </label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                               placeholder="Project inquiry / Job opportunity / Just saying hi..."
                               class="w-full bg-dark border rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600
                                      font-mono focus:outline-none focus:border-accent transition-colors duration-200
                                      {{ $errors->has('subject') ? 'border-red-400' : 'border-border' }}">
                    </div>

                    {{-- Message --}}
                    <div>
                        <label class="block font-mono text-xs text-gray-400 mb-2" for="message">
                            Message <span class="text-accent">*</span>
                        </label>
                        <textarea id="message" name="message" rows="6"
                                  placeholder="Tell me about your project or what you'd like to discuss..."
                                  class="w-full bg-dark border rounded-xl px-4 py-3 text-sm text-white placeholder-gray-600
                                         font-mono focus:outline-none focus:border-accent transition-colors duration-200
                                         resize-none {{ $errors->has('message') ? 'border-red-400' : 'border-border' }}">{{ old('message') }}</textarea>
                        <div class="flex justify-between mt-1">
                            <span class="font-mono text-xs text-gray-600">Minimum 10 characters</span>
                            <span id="char-count" class="font-mono text-xs text-gray-600">0 / 2000</span>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="flex items-center justify-between">
                        <p class="font-mono text-xs text-gray-600">
                            I typically respond within <span class="text-accent">24 hours</span>
                        </p>
                        <button type="submit"
                                class="font-mono text-sm bg-accent text-dark px-8 py-3 rounded-xl font-bold
                                       hover:bg-white transition-all duration-200 hover:scale-105
                                       flex items-center gap-2">
                            Send Message
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
// Character counter for textarea
const msg = document.getElementById('message');
const counter = document.getElementById('char-count');
if (msg) {
    msg.addEventListener('input', () => {
        const len = msg.value.length;
        counter.textContent = len + ' / 2000';
        counter.style.color = len > 1800 ? '#f87171' : '#4B5563';
    });
}
</script>
@endpush
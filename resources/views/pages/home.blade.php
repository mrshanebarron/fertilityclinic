@extends('layouts.app')
@section('title', 'Fertility Specialist — Online Consultations & IVF in Greece')
@section('content')

    <section class="relative bg-slate-900 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-teal-900/30 to-slate-900"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-36">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <p class="text-teal-400 text-sm font-medium tracking-wide mb-4">Board-Certified Reproductive Specialist</p>
                    <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl text-white leading-[1.15] mb-6">Expert fertility care,<br><em class="text-teal-400">wherever you are</em></h1>
                    <p class="text-cream-200/60 text-lg leading-relaxed mb-10 max-w-lg">Online consultations with a specialist who takes the time to listen. IVF treatment in Greece with transparent pricing and world-class outcomes.</p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('consultations') }}" class="px-7 py-3.5 bg-teal-500 text-white text-sm font-medium rounded-lg hover:bg-teal-600 transition">Book a Consultation — €250</a>
                        <a href="{{ route('ivf') }}" class="px-7 py-3.5 border border-white/20 text-white text-sm rounded-lg hover:bg-white/10 transition">Learn About IVF in Greece</a>
                    </div>
                </div>
                <div class="hidden lg:flex justify-center">
                    <div class="w-80 h-96 bg-teal-800/30 rounded-2xl border border-teal-500/20 flex items-center justify-center">
                        <div class="text-center">
                            <div class="w-24 h-24 bg-teal-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="font-serif text-4xl text-teal-400">VS</span>
                            </div>
                            <p class="text-sm text-teal-400/60 uppercase tracking-wider">Dr. Sarafis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white border-b border-cream-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                @foreach($stats as $label => $val)
                    <div>
                        <div class="font-serif text-3xl md:text-4xl text-teal-500 mb-1">{{ $val }}</div>
                        <div class="text-xs uppercase tracking-wider text-slate-800/40">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-14">
            <p class="text-xs uppercase tracking-[0.2em] text-teal-600 mb-3">How I Can Help</p>
            <h2 class="font-serif text-3xl md:text-4xl text-slate-900">Your fertility journey,<br>guided with care</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($services as $s)
                <a href="{{ route($s['link'] === 'consultations' ? 'consultations' : ($s['link'] === 'ivf' ? 'ivf' : 'book')) }}" class="group bg-white rounded-xl border border-cream-200 p-8 hover:border-teal-300 hover:shadow-lg hover:shadow-teal-500/5 transition-all">
                    <div class="w-12 h-12 bg-teal-50 rounded-lg flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-teal-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            @if($s['icon'] === 'consultation')
                                <path d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            @elseif($s['icon'] === 'ivf')
                                <path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                            @else
                                <path d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                            @endif
                        </svg>
                    </div>
                    <h3 class="font-serif text-xl text-slate-900 mb-3 group-hover:text-teal-600 transition">{{ $s['title'] }}</h3>
                    <p class="text-sm text-slate-800/60 leading-relaxed">{{ $s['desc'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="bg-teal-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center mb-12">
                <h2 class="font-serif text-3xl text-white mb-3">What patients say</h2>
                <p class="text-teal-100/60">Real experiences from patients around the world</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($testimonials as $t)
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-8 border border-white/10">
                        <svg class="w-8 h-8 text-white/20 mb-4" fill="currentColor" viewBox="0 0 24 24"><path d="M11.192 15.757c0-.88-.23-1.618-.69-2.217-.326-.412-.768-.683-1.327-.812-.55-.128-1.07-.137-1.54-.028-.16-.95.1-1.956.76-3.022.66-1.065 1.515-1.867 2.558-2.403L9.373 5c-.8.396-1.56.898-2.26 1.505-.71.607-1.34 1.305-1.9 2.094s-.98 1.68-1.25 2.69-.346 2.04-.217 3.1c.168 1.4.62 2.52 1.356 3.35.735.84 1.652 1.26 2.748 1.26.965 0 1.766-.29 2.4-.878.628-.576.943-1.28.943-2.108v-.256zm9.143 0c0-.88-.23-1.618-.69-2.217-.326-.42-.77-.695-1.327-.825-.56-.13-1.07-.14-1.55-.03-.16-.94.09-1.95.75-3.02.66-1.06 1.52-1.86 2.56-2.4L18.49 5c-.8.396-1.555.898-2.26 1.505-.708.607-1.34 1.305-1.894 2.094-.556.79-.97 1.68-1.24 2.69-.273 1.01-.345 2.04-.217 3.1.165 1.4.615 2.52 1.35 3.35.732.84 1.648 1.26 2.748 1.26.963 0 1.763-.29 2.4-.878.63-.576.945-1.28.945-2.108v-.256z"/></svg>
                        <p class="text-white/90 text-sm leading-relaxed mb-6">{{ $t['text'] }}</p>
                        <div>
                            <p class="text-white font-medium text-sm">{{ $t['name'] }}</p>
                            <p class="text-teal-100/50 text-xs">{{ $t['from'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <h2 class="font-serif text-3xl text-slate-900 mb-4">Ready to take the next step?</h2>
        <p class="text-slate-800/50 mb-8 max-w-lg mx-auto">Whether you're just starting to explore your options or you've been on this journey for years — I'm here to help you make informed decisions.</p>
        <a href="{{ route('consultations') }}" class="inline-block px-8 py-4 bg-teal-500 text-white font-medium rounded-lg hover:bg-teal-600 transition">Book Your Consultation</a>
    </section>

@endsection

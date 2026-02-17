@extends('layouts.app')
@section('title', 'Safari Fertility App')
@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-teal-600 mb-3">Safari App</p>
                <h1 class="font-serif text-4xl md:text-5xl text-slate-900 leading-tight mb-6">Your fertility companion,<br>in your pocket</h1>
                <p class="text-slate-800/60 leading-relaxed mb-8">Track your cycle, manage medications, log symptoms, and access evidence-based content — all in one app designed by a fertility specialist.</p>
                <div class="flex flex-wrap gap-4 mb-8">
                    <button class="px-7 py-3.5 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800 transition flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg>
                        App Store
                    </button>
                    <button class="px-7 py-3.5 bg-slate-900 text-white text-sm font-medium rounded-lg hover:bg-slate-800 transition flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M3.609 1.814L13.792 12 3.61 22.186a.996.996 0 01-.61-.92V2.734a1 1 0 01.609-.92zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.198l2.807 1.626a1 1 0 010 1.73l-2.808 1.626L15.206 12l2.492-2.491zM5.864 2.658L16.8 9.99l-2.3 2.3-8.636-8.632z"/></svg>
                        Google Play
                    </button>
                </div>
                <p class="text-xs text-slate-800/40">Free to download. Premium features available for €19/year.</p>
            </div>
            <div class="flex justify-center">
                <div class="w-56 h-96 bg-slate-900 rounded-[2rem] border-4 border-slate-800 flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-teal-500/20 rounded-2xl flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-teal-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/></svg>
                        </div>
                        <p class="text-white text-sm font-medium">Safari</p>
                        <p class="text-teal-400/60 text-[10px]">Fertility Companion</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white border-y border-cream-200 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <h2 class="font-serif text-3xl text-slate-900 mb-3">Everything you need, one app</h2>
                <p class="text-slate-800/50">Designed by a fertility specialist. Built for patients.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($features as $f)
                    <div class="p-6">
                        <h3 class="font-medium text-slate-900 mb-2">{{ $f['title'] }}</h3>
                        <p class="text-sm text-slate-800/50 leading-relaxed">{{ $f['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <h2 class="font-serif text-3xl text-slate-900 mb-4">Unlock premium features</h2>
        <p class="text-slate-800/50 mb-8 max-w-lg mx-auto">Get AI-powered protocol support, direct doctor messaging, advanced analytics, and exclusive webinars for just €19/year.</p>
        <a href="{{ route('app.premium') }}" class="inline-block px-7 py-3.5 bg-teal-500 text-white text-sm font-medium rounded-lg hover:bg-teal-600 transition">View Premium Features</a>
    </section>
@endsection

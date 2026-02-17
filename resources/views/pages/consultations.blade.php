@extends('layouts.app')
@section('title', 'Online Fertility Consultations')
@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="max-w-3xl mb-16">
            <p class="text-xs uppercase tracking-[0.2em] text-teal-600 mb-3">Consultations</p>
            <h1 class="font-serif text-4xl md:text-5xl text-slate-900 leading-tight mb-6">Expert guidance,<br>from anywhere</h1>
            <p class="text-slate-800/60 leading-relaxed">Video consultations with a board-certified fertility specialist. Thorough, unhurried, and available to patients worldwide. Every consultation includes a detailed written summary.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 mb-20">
            @foreach($packages as $i => $pkg)
                <div class="bg-white rounded-xl border {{ $i === 0 ? 'border-teal-300 ring-2 ring-teal-500/10' : 'border-cream-200' }} p-8 relative">
                    @if($i === 0)
                        <span class="absolute -top-3 left-6 bg-teal-500 text-white text-[10px] uppercase tracking-wider px-3 py-1 rounded-full">Most Popular</span>
                    @endif
                    <div class="mb-6">
                        <h3 class="font-serif text-xl text-slate-900 mb-1">{{ $pkg['name'] }}</h3>
                        <p class="text-xs text-slate-800/40">{{ $pkg['duration'] }} video call</p>
                    </div>
                    <div class="mb-6">
                        <span class="font-serif text-4xl text-teal-500">€{{ $pkg['price'] }}</span>
                    </div>
                    <p class="text-sm text-slate-800/60 leading-relaxed mb-6">{{ $pkg['desc'] }}</p>
                    <ul class="space-y-3 mb-8">
                        @foreach($pkg['includes'] as $item)
                            <li class="flex items-start gap-2 text-sm text-slate-800/70">
                                <svg class="w-4 h-4 text-teal-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.5 12.75l6 6 9-13.5"/></svg>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('contact') }}" class="block w-full text-center py-3 {{ $i === 0 ? 'bg-teal-500 text-white hover:bg-teal-600' : 'border border-teal-500 text-teal-600 hover:bg-teal-50' }} rounded-lg text-sm font-medium transition">Book Now</a>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-slate-900 py-20">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="font-serif text-3xl text-white mb-3">How it works</h2>
                <p class="text-cream-200/50">Four simple steps from booking to your personalised plan</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($process as $step => $desc)
                    <div>
                        <div class="w-10 h-10 border border-teal-400/30 rounded-full flex items-center justify-center mb-4">
                            <span class="text-sm text-teal-400 font-mono">{{ $loop->iteration }}</span>
                        </div>
                        <h3 class="text-white font-medium text-sm mb-2">{{ $step }}</h3>
                        <p class="text-cream-200/40 text-xs leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <h2 class="font-serif text-3xl text-slate-900 mb-4">Have questions before booking?</h2>
        <p class="text-slate-800/50 mb-6">Check our FAQ or send a message. There's absolutely no pressure — I want you to feel confident before you book.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('faq') }}" class="px-6 py-3 border border-cream-200 text-slate-800 text-sm rounded-lg hover:border-teal-300 transition">Read the FAQ</a>
            <a href="{{ route('contact') }}" class="px-6 py-3 bg-teal-500 text-white text-sm font-medium rounded-lg hover:bg-teal-600 transition">Contact Us</a>
        </div>
    </section>
@endsection

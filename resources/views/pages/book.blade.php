@extends('layouts.app')
@section('title', 'The Fertility Navigator — Book')
@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-amber-400 mb-3">New Book</p>
                <h1 class="font-serif text-4xl md:text-5xl text-slate-900 leading-tight mb-6">The Fertility Navigator</h1>
                <p class="text-lg text-slate-800/60 leading-relaxed mb-4">Evidence-based guidance for your fertility journey. Written by Dr. Vassilis Sarafis to help you understand your options and make informed decisions.</p>
                <p class="text-sm text-slate-800/40 mb-8">Available in English. Digital edition — instant download after purchase.</p>
                <div class="flex flex-wrap items-center gap-4 mb-8">
                    <a href="#chapters" class="px-7 py-3.5 bg-amber-400 text-white text-sm font-medium rounded-lg hover:bg-amber-500 transition">View Chapters</a>
                    <a href="{{ route('book.resources') }}" class="text-sm text-teal-600 hover:text-teal-700 transition">Free Resources &rarr;</a>
                </div>
                <div class="flex items-center gap-6 text-sm text-slate-800/50">
                    <span>8 chapters</span>
                    <span class="text-slate-800/20">|</span>
                    <span>220 pages</span>
                    <span class="text-slate-800/20">|</span>
                    <span>PDF + ePub</span>
                </div>
            </div>
            <div class="flex justify-center">
                <div class="w-64 h-80 bg-gradient-to-br from-teal-500 to-teal-700 rounded-lg shadow-2xl shadow-teal-500/20 flex items-center justify-center border border-teal-400/30">
                    <div class="text-center px-6">
                        <p class="text-teal-100/50 text-[10px] uppercase tracking-widest mb-3">Dr. Vassilis Sarafis</p>
                        <p class="font-serif text-2xl text-white leading-tight mb-2">The Fertility Navigator</p>
                        <div class="w-8 h-px bg-amber-400/60 mx-auto my-3"></div>
                        <p class="text-teal-100/40 text-[10px] uppercase tracking-wider">Evidence-Based Guide</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="chapters" class="bg-white border-y border-cream-200 py-20">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-slate-900 mb-10">What's inside</h2>
            <div class="grid md:grid-cols-2 gap-6">
                @foreach($chapters as $title => $desc)
                    <div class="flex gap-4 py-4 {{ !$loop->last ? '' : '' }}">
                        <span class="font-mono text-xs text-teal-400/60 mt-1">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3 class="text-sm font-medium text-slate-900 mb-1">{{ $title }}</h3>
                            <p class="text-sm text-slate-800/50">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <h2 class="font-serif text-3xl text-slate-900 mb-10">What readers say</h2>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($reviews as $r)
                <div class="bg-cream-100 rounded-xl p-6 border border-cream-200">
                    <p class="text-sm text-slate-800/70 leading-relaxed mb-4">"{{ $r['text'] }}"</p>
                    <div>
                        <p class="text-sm font-medium text-slate-900">{{ $r['name'] }}</p>
                        <p class="text-xs text-slate-800/40">{{ $r['role'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-slate-900 py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="font-serif text-3xl text-white mb-4">Get the bonus materials</h2>
            <p class="text-cream-200/50 mb-8">Book purchasers get access to exclusive video content, guided relaxation audio, and monthly live Q&A sessions.</p>
            <a href="{{ route('book.bonus') }}" class="inline-block px-7 py-3.5 bg-amber-400 text-white text-sm font-medium rounded-lg hover:bg-amber-500 transition">View Bonus Content</a>
        </div>
    </section>
@endsection

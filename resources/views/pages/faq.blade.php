@extends('layouts.app')
@section('title', 'FAQ')
@section('content')
    <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="mb-14">
            <p class="text-xs uppercase tracking-[0.2em] text-teal-600 mb-3">FAQ</p>
            <h1 class="font-serif text-4xl text-slate-900 mb-4">Frequently asked questions</h1>
            <p class="text-slate-800/60">Answers to the most common questions about consultations, IVF in Greece, and our services.</p>
        </div>

        <div class="space-y-0" x-data="{ open: null }">
            @foreach($faqs as $i => $faq)
                <div class="border-b border-cream-200">
                    <button @click="open = open === {{ $i }} ? null : {{ $i }}" class="w-full flex items-start justify-between gap-4 py-5 text-left">
                        <h3 class="font-medium text-slate-900 text-sm leading-relaxed">{{ $faq['q'] }}</h3>
                        <svg class="w-5 h-5 text-slate-800/30 flex-shrink-0 mt-0.5 transition-transform" :class="open === {{ $i }} && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                    </button>
                    <div x-show="open === {{ $i }}" x-collapse>
                        <p class="text-sm text-slate-800/60 leading-relaxed pb-5">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-teal-50 border-y border-teal-100 py-16">
        <div class="max-w-3xl mx-auto px-4 text-center">
            <h2 class="font-serif text-2xl text-slate-900 mb-3">Still have questions?</h2>
            <p class="text-sm text-slate-800/50 mb-6">I'm happy to answer any questions before you book. There's no pressure and no obligation.</p>
            <a href="{{ route('contact') }}" class="inline-block px-6 py-3 bg-teal-500 text-white text-sm font-medium rounded-lg hover:bg-teal-600 transition">Send a Message</a>
        </div>
    </section>
@endsection

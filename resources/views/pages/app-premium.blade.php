@extends('layouts.app')
@section('title', 'Safari App Premium')
@section('content')
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-14">
            <a href="{{ route('app') }}" class="inline-flex items-center gap-2 text-sm text-slate-800/40 hover:text-teal-600 transition mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Back to Safari App
            </a>
            <p class="text-xs uppercase tracking-[0.2em] text-amber-400 mb-3">Premium</p>
            <h1 class="font-serif text-4xl text-slate-900 mb-4">Unlock the full experience</h1>
            <p class="text-slate-800/60 max-w-lg mx-auto">Advanced tools, direct access, and personalised support to help you navigate your fertility journey with confidence.</p>
        </div>

        <div class="bg-white rounded-xl border-2 border-teal-300 p-8 mb-12 text-center">
            <div class="mb-4">
                <span class="font-serif text-5xl text-teal-500">€19</span>
                <span class="text-slate-800/40 text-sm">/year</span>
            </div>
            <p class="text-sm text-slate-800/50 mb-6">Cancel anytime. 7-day free trial included.</p>
            <button class="px-8 py-3.5 bg-teal-500 text-white font-medium rounded-lg hover:bg-teal-600 transition">Start Free Trial</button>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            @foreach($premiumFeatures as $f)
                <div class="bg-cream-100 rounded-xl border border-cream-200 p-6">
                    <div class="w-10 h-10 bg-teal-500/10 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-teal-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z"/></svg>
                    </div>
                    <h3 class="font-serif text-lg text-slate-900 mb-2">{{ $f['title'] }}</h3>
                    <p class="text-sm text-slate-800/50 leading-relaxed">{{ $f['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection

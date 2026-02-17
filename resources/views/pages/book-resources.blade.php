@extends('layouts.app')
@section('title', 'Free Fertility Resources')
@section('content')
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="mb-14">
            <a href="{{ route('book') }}" class="inline-flex items-center gap-2 text-sm text-slate-800/40 hover:text-teal-600 transition mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Back to Book
            </a>
            <h1 class="font-serif text-4xl text-slate-900 mb-4">Free Resources</h1>
            <p class="text-slate-800/60 leading-relaxed">Downloadable guides, checklists, and trackers to support your fertility journey. No purchase required — just sign up for our newsletter.</p>
        </div>

        <div class="space-y-6">
            @foreach($resources as $r)
                <div class="bg-white rounded-xl border border-cream-200 p-6 flex items-start gap-6">
                    <div class="w-12 h-12 bg-teal-50 rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="text-xs font-mono text-teal-500 font-medium">{{ $r['format'] }}</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-medium text-slate-900 mb-1">{{ $r['title'] }}</h3>
                        <p class="text-sm text-slate-800/50 leading-relaxed">{{ $r['desc'] }}</p>
                    </div>
                    <button class="px-4 py-2 border border-teal-500 text-teal-600 text-sm rounded-lg hover:bg-teal-50 transition flex-shrink-0">Download</button>
                </div>
            @endforeach
        </div>

        <div class="bg-teal-50 rounded-xl border border-teal-100 p-8 mt-12 text-center">
            <h3 class="font-serif text-xl text-slate-900 mb-2">Get all resources delivered to your inbox</h3>
            <p class="text-sm text-slate-800/50 mb-6">Sign up for our newsletter and receive the complete resource pack plus monthly fertility insights.</p>
            <form class="flex gap-3 max-w-md mx-auto">
                <input type="email" placeholder="your@email.com" class="flex-1 px-4 py-3 bg-white border border-cream-200 rounded-lg text-sm focus:border-teal-500 outline-none transition">
                <button type="submit" class="px-6 py-3 bg-teal-500 text-white text-sm font-medium rounded-lg hover:bg-teal-600 transition">Subscribe</button>
            </form>
        </div>
    </section>
@endsection

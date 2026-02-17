@extends('layouts.app')
@section('title', 'Book Bonus Content')
@section('content')
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="mb-14">
            <a href="{{ route('book') }}" class="inline-flex items-center gap-2 text-sm text-slate-800/40 hover:text-teal-600 transition mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                Back to Book
            </a>
            <p class="text-xs uppercase tracking-[0.2em] text-amber-400 mb-3">Exclusive</p>
            <h1 class="font-serif text-4xl text-slate-900 mb-4">Bonus Content</h1>
            <p class="text-slate-800/60 leading-relaxed">Exclusive materials for readers of The Fertility Navigator. Enter your purchase code below to unlock access.</p>
        </div>

        <div class="bg-cream-100 rounded-xl border border-cream-200 p-6 mb-12">
            <form class="flex gap-3 max-w-lg">
                <input type="text" placeholder="Enter your purchase code" class="flex-1 px-4 py-3 bg-white border border-cream-200 rounded-lg text-sm focus:border-teal-500 outline-none transition">
                <button type="submit" class="px-6 py-3 bg-teal-500 text-white text-sm font-medium rounded-lg hover:bg-teal-600 transition">Unlock</button>
            </form>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            @foreach($bonuses as $b)
                <div class="bg-white rounded-xl border border-cream-200 p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-[10px] uppercase tracking-widest px-2 py-0.5 rounded-full {{ $b['type'] === 'video' ? 'bg-teal-50 text-teal-600' : ($b['type'] === 'audio' ? 'bg-purple-50 text-purple-600' : ($b['type'] === 'live' ? 'bg-amber-50 text-amber-600' : 'bg-slate-100 text-slate-600')) }}">{{ $b['type'] }}</span>
                    </div>
                    <h3 class="font-serif text-lg text-slate-900 mb-2">{{ $b['title'] }}</h3>
                    <p class="text-sm text-slate-800/50 leading-relaxed">{{ $b['desc'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-12 text-center">
            <p class="text-sm text-slate-800/40">Don't have the book yet?</p>
            <a href="{{ route('book') }}" class="text-sm text-teal-600 hover:text-teal-700 transition font-medium">Get The Fertility Navigator &rarr;</a>
        </div>
    </section>
@endsection

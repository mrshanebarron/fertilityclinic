@extends('layouts.app')
@section('title', 'Resources & Blog')
@section('content')
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="mb-14">
            <p class="text-xs uppercase tracking-[0.2em] text-teal-600 mb-3">Resources</p>
            <h1 class="font-serif text-4xl text-slate-900 mb-4">Evidence-based fertility insights</h1>
            <p class="text-slate-800/60 leading-relaxed">Articles and guides written by Dr. Sarafis to help you understand fertility science, treatment options, and the journey ahead.</p>
        </div>

        <div class="space-y-0">
            @foreach($posts as $post)
                <a href="{{ route('blog.show', $post['slug']) }}" class="group block py-8 {{ !$loop->first ? 'border-t border-cream-200' : '' }}">
                    <div class="flex items-start justify-between gap-8">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="text-[10px] uppercase tracking-widest text-teal-600 bg-teal-50 px-2 py-0.5 rounded-full">{{ $post['category'] }}</span>
                                <span class="text-xs text-slate-800/40">{{ $post['read'] }} read</span>
                            </div>
                            <h2 class="font-serif text-xl text-slate-900 group-hover:text-teal-600 transition mb-2 leading-snug">{{ $post['title'] }}</h2>
                            <p class="text-sm text-slate-800/50 leading-relaxed">{{ $post['excerpt'] }}</p>
                        </div>
                        <div class="hidden sm:flex flex-col items-end flex-shrink-0 pt-1">
                            <span class="text-sm text-slate-800/30">{{ $post['date'] }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="bg-teal-50 border-y border-teal-100 py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="font-serif text-2xl text-slate-900 mb-3">Get fertility insights in your inbox</h2>
            <p class="text-sm text-slate-800/50 mb-6">Evidence-based articles, a few times a year. No spam, no selling.</p>
            <form class="flex gap-3 max-w-md mx-auto">
                <input type="email" placeholder="your@email.com" class="flex-1 px-4 py-3 bg-white border border-cream-200 rounded-lg text-sm focus:border-teal-500 outline-none transition">
                <button type="submit" class="px-6 py-3 bg-teal-500 text-white text-sm font-medium rounded-lg hover:bg-teal-600 transition">Subscribe</button>
            </form>
        </div>
    </section>
@endsection

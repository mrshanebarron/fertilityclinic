@extends('layouts.app')
@section('title', $post['title'])
@section('content')
    <article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-800/40 hover:text-teal-600 transition mb-8">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            All Resources
        </a>
        <div class="flex items-center gap-3 mb-4">
            <span class="text-[10px] uppercase tracking-widest text-teal-600 bg-teal-50 px-2 py-0.5 rounded-full">{{ $post['category'] }}</span>
            <span class="text-xs text-slate-800/40">{{ $post['date'] }}</span>
            <span class="text-xs text-slate-800/40">{{ $post['read'] }} read</span>
        </div>
        <h1 class="font-serif text-3xl md:text-4xl text-slate-900 leading-snug mb-8">{{ $post['title'] }}</h1>

        <div class="aspect-[16/9] bg-cream-100 rounded-xl flex items-center justify-center border border-cream-200 mb-10">
            <div class="text-center">
                <svg class="w-16 h-16 text-cream-200 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="0.5" viewBox="0 0 24 24"><path d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
                <p class="text-xs text-cream-200/50 uppercase tracking-wider">Article image</p>
            </div>
        </div>

        <div class="space-y-5 text-slate-800/70 leading-relaxed">
            <p class="text-lg text-slate-800/80 leading-relaxed">{{ $post['excerpt'] }}</p>
            <p>{{ $post['body'] }}</p>
            <p>This is the kind of nuanced, evidence-based information that I believe every patient deserves access to. Fertility medicine is complex, and the internet is full of conflicting advice. My goal with these resources is to help you separate signal from noise — so you can make decisions based on science, not fear.</p>
            <p>If you have questions about anything covered here, <a href="{{ route('contact') }}" class="text-teal-600 hover:text-teal-700 underline underline-offset-2">don't hesitate to reach out</a>. I'm always happy to clarify.</p>
        </div>

        <div class="border-t border-cream-200 mt-12 pt-8">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-teal-500 rounded-full flex items-center justify-center">
                    <span class="font-serif text-sm text-white font-bold">VS</span>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-900">Dr. Vassilis Sarafis</p>
                    <p class="text-xs text-slate-800/40">Board-Certified Reproductive Specialist</p>
                </div>
            </div>
        </div>
    </article>

    @if(count($related))
        <section class="border-t border-cream-200">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <h2 class="text-xs uppercase tracking-wider text-slate-800/40 mb-8">Continue Reading</h2>
                <div class="space-y-6">
                    @foreach($related as $r)
                        <a href="{{ route('blog.show', $r['slug']) }}" class="group flex items-start justify-between gap-6">
                            <div>
                                <h3 class="font-serif text-lg text-slate-900 group-hover:text-teal-600 transition mb-1">{{ $r['title'] }}</h3>
                                <p class="text-sm text-slate-800/40">{{ $r['category'] }} &middot; {{ $r['read'] }} read</p>
                            </div>
                            <svg class="w-5 h-5 text-slate-800/20 group-hover:text-teal-500 group-hover:translate-x-1 transition-all flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

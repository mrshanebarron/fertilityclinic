@extends('layouts.app')
@section('title', 'About Dr. Sarafis')
@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid lg:grid-cols-2 gap-16 items-start">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-teal-600 mb-3">About</p>
                <h1 class="font-serif text-4xl md:text-5xl text-slate-900 leading-tight mb-8">Dr. Vassilis Sarafis</h1>
                <div class="space-y-5 text-slate-800/60 leading-relaxed">
                    <p>I'm a board-certified reproductive specialist based in Larisa, Greece, with over 18 years of experience in fertility medicine. My practice combines clinical excellence with genuine compassion — because fertility treatment is as much an emotional journey as a medical one.</p>
                    <p>I trained at the University of Thessaly and completed my PhD in Reproductive Endocrinology and Infertility. After a fellowship in Assisted Reproduction at the University Hospital of Larisa, I spent a decade in clinical practice before launching my international consultation service in 2022.</p>
                    <p>My approach is simple: I listen carefully, I explain thoroughly, and I give honest assessments. I won't recommend treatment you don't need, and I won't promise outcomes I can't deliver. What I will do is make sure you understand every option available to you, so you can make decisions with confidence.</p>
                </div>
            </div>
            <div class="lg:mt-12">
                <div class="aspect-[3/4] bg-cream-100 rounded-xl flex items-center justify-center border border-cream-200">
                    <div class="text-center">
                        <div class="w-28 h-28 bg-teal-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="font-serif text-5xl text-teal-500">VS</span>
                        </div>
                        <p class="text-xs text-cream-200 uppercase tracking-wider">Professional headshot</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-900 py-20">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xs uppercase tracking-[0.2em] text-teal-400 mb-8">Credentials & Memberships</h2>
            <div class="grid md:grid-cols-2 gap-4">
                @foreach($credentials as $c)
                    <div class="flex items-start gap-3 py-3">
                        <svg class="w-5 h-5 text-teal-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.5 12.75l6 6 9-13.5"/></svg>
                        <p class="text-sm text-cream-200/70">{{ $c }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <h2 class="font-serif text-3xl text-slate-900 mb-10">Career milestones</h2>
        <div class="space-y-0">
            @foreach($milestones as $year => $event)
                <div class="flex gap-8 py-5 border-b border-cream-200">
                    <span class="font-serif text-2xl text-teal-400/60 w-20 flex-shrink-0">{{ $year }}</span>
                    <p class="text-slate-800/70 text-sm leading-relaxed">{{ $event }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-teal-50 border-y border-teal-100 py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <blockquote class="font-serif text-2xl md:text-3xl text-slate-800 italic leading-relaxed mb-6">"Fertility medicine isn't just about science — it's about people. Every patient who walks through my door deserves to be heard, understood, and treated with dignity."</blockquote>
            <cite class="text-sm text-teal-600 not-italic font-medium">Dr. Vassilis Sarafis</cite>
        </div>
    </section>
@endsection

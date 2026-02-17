@extends('layouts.app')
@section('title', 'IVF Treatment in Greece')
@section('content')
    <section class="relative bg-slate-900">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-teal-900/20 to-slate-900"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28">
            <div class="max-w-3xl">
                <p class="text-teal-400 text-sm tracking-wide mb-4">IVF in Greece</p>
                <h1 class="font-serif text-4xl md:text-5xl text-white leading-tight mb-6">World-class fertility treatment,<br>at transparent prices</h1>
                <p class="text-cream-200/60 text-lg leading-relaxed mb-8">Greece offers exceptional IVF outcomes at a fraction of US and UK costs. EU medical standards, English-speaking teams, and one of Europe's most progressive legal frameworks for reproductive medicine.</p>
                <a href="{{ route('consultations') }}" class="inline-block px-7 py-3.5 bg-teal-500 text-white text-sm font-medium rounded-lg hover:bg-teal-600 transition">Discuss Your Options — Book a Consultation</a>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center mb-14">
            <h2 class="font-serif text-3xl text-slate-900 mb-3">Why patients choose Greece</h2>
            <p class="text-slate-800/50 max-w-lg mx-auto">Thousands of international patients travel to Greece each year for fertility treatment. Here's why.</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($advantages as $a)
                <div class="bg-white rounded-xl border border-cream-200 p-7">
                    <h3 class="font-serif text-lg text-slate-900 mb-3">{{ $a['title'] }}</h3>
                    <p class="text-sm text-slate-800/60 leading-relaxed">{{ $a['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-cream-100 border-y border-cream-200 py-20">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="font-serif text-3xl text-slate-900 mb-3">Transparent pricing</h2>
                <p class="text-slate-800/50">All prices include medical fees. No hidden charges, no surprise add-ons.</p>
            </div>
            <div class="bg-white rounded-xl border border-cream-200 overflow-hidden">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-cream-200 bg-cream-50">
                            <th class="text-left text-xs uppercase tracking-wider text-slate-800/40 px-6 py-4">Treatment</th>
                            <th class="text-left text-xs uppercase tracking-wider text-slate-800/40 px-6 py-4">Starting From</th>
                            <th class="text-left text-xs uppercase tracking-wider text-slate-800/40 px-6 py-4 hidden md:table-cell">Includes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pricing as $p)
                            <tr class="{{ !$loop->last ? 'border-b border-cream-100' : '' }}">
                                <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $p['treatment'] }}</td>
                                <td class="px-6 py-4"><span class="font-serif text-xl text-teal-500">€{{ $p['price'] }}</span></td>
                                <td class="px-6 py-4 text-sm text-slate-800/50 hidden md:table-cell">{{ $p['includes'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-slate-800/40 text-center mt-4">Prices are indicative and may vary based on individual protocol. Full breakdown provided after consultation.</p>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <h2 class="font-serif text-3xl text-slate-900 mb-4">Is IVF in Greece right for you?</h2>
        <p class="text-slate-800/50 mb-8 max-w-lg mx-auto">Every situation is different. Book a consultation to discuss your specific case, and I'll give you an honest assessment of your options.</p>
        <a href="{{ route('consultations') }}" class="inline-block px-8 py-4 bg-teal-500 text-white font-medium rounded-lg hover:bg-teal-600 transition">Book a Consultation</a>
    </section>
@endsection

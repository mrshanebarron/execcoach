@extends('layouts.app')
@section('title', 'Coaching Programs')
@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-2xl mb-14">
            <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-3">Coaching</p>
            <h1 class="font-serif text-4xl md:text-5xl text-navy-500 leading-tight mb-4">Programs designed for where you are</h1>
            <p class="text-slate-500 leading-relaxed">Every leader faces different challenges at different stages. These programs aren't rigid prescriptions — they're starting points for a conversation about what you actually need.</p>
        </div>

        <div class="space-y-6">
            @foreach($programs as $slug => $p)
                <a href="{{ route('coaching.show', $slug) }}" class="group block border border-slate-200 bg-white p-6 md:p-8 hover:border-gold-400 transition">
                    <div class="flex items-start justify-between gap-6">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h2 class="font-serif text-2xl text-navy-500 group-hover:text-gold-600 transition">{{ $p['title'] }}</h2>
                            </div>
                            <p class="text-slate-500 mb-4">{{ $p['tagline'] }}</p>
                            <div class="flex flex-wrap gap-4 text-xs text-slate-400">
                                <span>{{ $p['duration'] }}</span>
                                <span>·</span>
                                <span>{{ $p['format'] }}</span>
                                <span>·</span>
                                <span class="text-navy-500 font-medium">{{ $p['price'] }}</span>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-slate-300 group-hover:text-gold-500 group-hover:translate-x-1 transition-all flex-shrink-0 mt-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="bg-navy-500">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
            <p class="font-serif text-2xl text-cream-100 mb-3">Not sure which program fits?</p>
            <p class="text-sm text-cream-400 mb-8">A discovery call is the best way to explore what you need. No commitment, no pressure.</p>
            <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gold-500 text-white text-sm font-medium hover:bg-gold-600 transition">
                Book a Free Discovery Call
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </section>
@endsection

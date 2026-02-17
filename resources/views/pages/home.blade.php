@extends('layouts.app')
@section('title', 'Executive Coach & Leadership Consultant')
@section('content')
    {{-- Hero --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-4">Executive Coach & Leadership Consultant</p>
                <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl text-navy-500 leading-[1.1] mb-6">Better leaders.<br>Better decisions.<br>Better outcomes.</h1>
                <p class="text-lg text-slate-500 leading-relaxed mb-8 max-w-lg">I work with CEOs, founders, and senior leaders who want to lead with more clarity, less noise, and lasting impact.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('booking') }}" class="px-6 py-3 bg-navy-500 text-cream-100 text-sm font-medium hover:bg-gold-500 transition">Book a Discovery Call</a>
                    <a href="{{ route('coaching.index') }}" class="px-6 py-3 border border-slate-300 text-slate-700 text-sm font-medium hover:border-navy-500 hover:text-navy-500 transition">View Programs</a>
                </div>
            </div>
            <div class="aspect-[4/5] bg-navy-500/5 relative hidden lg:block">
                <div class="absolute inset-0 flex items-center justify-center">
                    <span class="font-serif text-[200px] text-navy-500/5 italic leading-none">A</span>
                </div>
                <div class="absolute bottom-6 left-6 right-6 bg-white/80 backdrop-blur p-4 border border-slate-200/60">
                    <p class="text-xs uppercase tracking-widest text-gold-500 mb-1">Credentials</p>
                    <p class="text-sm text-slate-600">ICF PCC · Stanford MBA · Marshall Goldsmith Certified</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="border-y border-slate-200/60 bg-white/50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                @foreach($stats as $stat)
                    <div class="text-center">
                        <p class="font-serif text-3xl md:text-4xl text-navy-500 mb-1">{{ $stat['value'] }}</p>
                        <p class="text-xs uppercase tracking-widest text-slate-400">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Programs --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="max-w-2xl mb-12">
            <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-3">Programs</p>
            <h2 class="font-serif text-3xl text-navy-500 mb-3">Coaching built around your challenge</h2>
            <p class="text-slate-500">Every engagement starts with understanding where you are and where you need to go. No templates. No generic frameworks.</p>
        </div>
        <div class="grid sm:grid-cols-2 gap-6">
            @foreach($programs as $p)
                <a href="{{ route('coaching.show', $p['slug']) }}" class="group border border-slate-200 p-6 hover:border-gold-400 transition bg-white">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="font-serif text-xl text-navy-500 group-hover:text-gold-600 transition mb-2">{{ $p['title'] }}</h3>
                            <p class="text-sm text-slate-500">{{ $p['tagline'] }}</p>
                        </div>
                        <svg class="w-5 h-5 text-slate-300 group-hover:text-gold-500 group-hover:translate-x-1 transition-all flex-shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="bg-navy-500">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-10 text-center">What Clients Say</p>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($testimonials as $t)
                    <div class="border border-cream-800/30 p-6">
                        <svg class="w-8 h-8 text-gold-500/40 mb-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                        <p class="text-sm text-cream-300 leading-relaxed mb-6">{{ $t['text'] }}</p>
                        <div>
                            <p class="text-sm text-cream-100 font-medium">{{ $t['name'] }}</p>
                            <p class="text-xs text-cream-500">{{ $t['role'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured Case Studies --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-3">Results</p>
                <h2 class="font-serif text-3xl text-navy-500">Real leaders, real outcomes</h2>
            </div>
            <a href="{{ route('cases.index') }}" class="text-sm text-slate-500 hover:text-navy-500 transition flex items-center gap-1">
                All case studies
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
        <div class="grid md:grid-cols-2 gap-6">
            @foreach($featured as $f)
                <a href="{{ route('cases.show', $f['slug']) }}" class="group border border-slate-200 p-8 hover:border-gold-400 transition bg-white">
                    <p class="text-xs uppercase tracking-widest text-gold-500 mb-2">{{ $f['industry'] }}</p>
                    <h3 class="font-serif text-2xl text-navy-500 group-hover:text-gold-600 transition mb-2">{{ $f['title'] }}</h3>
                    <p class="text-sm text-slate-500 mb-4">{{ $f['client'] }}</p>
                    <div class="flex items-center gap-2 pt-4 border-t border-slate-100">
                        <svg class="w-4 h-4 text-gold-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
                        <span class="text-sm font-medium text-navy-500">{{ $f['result'] }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- CTA --}}
    <section class="border-t border-slate-200/60">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
            <h2 class="font-serif text-3xl text-navy-500 mb-4">Ready to lead differently?</h2>
            <p class="text-slate-500 mb-8 max-w-lg mx-auto">A discovery call is free, confidential, and has no strings attached. It's a conversation about whether coaching is the right investment for you right now.</p>
            <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-gold-500 text-white text-sm font-medium hover:bg-gold-600 transition">
                Schedule Your Discovery Call
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </section>
@endsection

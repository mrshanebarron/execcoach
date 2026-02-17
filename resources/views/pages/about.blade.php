@extends('layouts.app')
@section('title', 'About')
@section('content')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 mb-20">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-3">About</p>
                <h1 class="font-serif text-4xl md:text-5xl text-navy-500 leading-tight mb-6">Alden Blake</h1>
                <p class="text-lg text-slate-500 leading-relaxed mb-4">I've spent 15 years inside the organizations I now coach — as a VP, a chief of staff, and a builder. I know what it feels like to lead through ambiguity, to manage a board, to fire someone you hired, to doubt yourself at 2 AM.</p>
                <p class="text-slate-500 leading-relaxed mb-4">That experience is the foundation of my coaching. I don't work from theory. I work from the lived reality of leading companies and teams through growth, crisis, and transformation.</p>
                <p class="text-slate-500 leading-relaxed">Based in the San Francisco Bay Area, I work with leaders globally — primarily CEOs, founders, and senior executives at technology, healthcare, and professional services companies.</p>
            </div>
            <div class="aspect-[4/5] bg-navy-500/5 relative">
                <div class="absolute inset-0 flex items-center justify-center">
                    <span class="font-serif text-[180px] text-navy-500/5 italic leading-none">A</span>
                </div>
            </div>
        </div>

        {{-- Credentials --}}
        <div class="border border-slate-200 bg-white p-8 mb-16">
            <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-6">Credentials & Education</p>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($credentials as $cred)
                    <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-gold-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.5 12.75l6 6 9-13.5"/></svg>
                        <span class="text-sm text-slate-700">{{ $cred }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Experience --}}
        <div class="mb-16">
            <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-8">Career</p>
            <div class="space-y-0">
                @foreach($experience as $exp)
                    <div class="grid md:grid-cols-4 gap-4 py-6 {{ !$loop->last ? 'border-b border-slate-200/60' : '' }}">
                        <div>
                            <p class="text-sm text-slate-400">{{ $exp['years'] }}</p>
                        </div>
                        <div class="md:col-span-3">
                            <h3 class="font-serif text-lg text-navy-500 mb-1">{{ $exp['role'] }}</h3>
                            <p class="text-sm text-gold-600 mb-2">{{ $exp['company'] }}</p>
                            <p class="text-sm text-slate-500 leading-relaxed">{{ $exp['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Values --}}
        <div class="border-t border-slate-200/60 pt-16">
            <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-8">How I Work</p>
            <div class="grid sm:grid-cols-2 gap-6">
                @foreach($values as $v)
                    <div class="border border-slate-200 p-6 bg-white">
                        <h3 class="font-serif text-lg text-navy-500 mb-2">{{ $v['title'] }}</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ $v['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@extends('layouts.app')
@section('title', $study['title'])
@section('content')
    <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <a href="{{ route('cases.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-navy-500 transition mb-10">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            All Case Studies
        </a>

        <div class="flex items-center gap-3 mb-4">
            <span class="text-xs uppercase tracking-widest text-gold-500">{{ $study['industry'] }}</span>
            <span class="text-xs text-slate-300">·</span>
            <span class="text-xs text-slate-400">{{ $study['program'] }} · {{ $study['duration'] }}</span>
        </div>

        <h1 class="font-serif text-3xl md:text-4xl text-navy-500 leading-tight mb-3">{{ $study['title'] }}</h1>
        <p class="text-lg text-slate-400 mb-10">{{ $study['subtitle'] }}</p>

        {{-- Client --}}
        <div class="border border-slate-200 bg-white p-5 mb-10">
            <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-1">Client</p>
            <p class="text-sm text-navy-500 font-medium">{{ $study['client'] }}</p>
        </div>

        {{-- Challenge --}}
        <div class="mb-10">
            <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-3">The Challenge</p>
            <p class="text-slate-600 leading-relaxed">{{ $study['challenge'] }}</p>
        </div>

        {{-- Approach --}}
        <div class="mb-10">
            <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-3">The Approach</p>
            <p class="text-slate-600 leading-relaxed">{{ $study['approach'] }}</p>
        </div>

        {{-- Results --}}
        <div class="border border-slate-200 bg-white p-6 mb-10">
            <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-4">Results</p>
            <ul class="space-y-3">
                @foreach($study['results'] as $result)
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-gold-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
                        <span class="text-sm text-slate-700 font-medium">{{ $result }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Quote --}}
        <div class="border-l-2 border-gold-500 pl-6 mb-10">
            <blockquote class="font-serif text-lg text-navy-500 leading-relaxed italic mb-2">{{ $study['quote'] }}</blockquote>
            <p class="text-sm text-slate-400">— {{ $study['client'] }}</p>
        </div>
    </section>

    {{-- Other Case Studies --}}
    @if(count($others))
        <section class="border-t border-slate-200/60">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-6">More Case Studies</p>
                <div class="space-y-3">
                    @foreach($others as $slug => $o)
                        <a href="{{ route('cases.show', $slug) }}" class="group flex items-center justify-between py-3 border-b border-slate-100">
                            <div>
                                <span class="text-xs uppercase tracking-widest text-gold-500">{{ $o['industry'] }}</span>
                                <h3 class="font-serif text-base text-navy-500 group-hover:text-gold-600 transition">{{ $o['title'] }}</h3>
                            </div>
                            <svg class="w-4 h-4 text-slate-300 group-hover:text-gold-500 transition flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

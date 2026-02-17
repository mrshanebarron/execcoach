@extends('layouts.app')
@section('title', $program['title'])
@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <a href="{{ route('coaching.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-navy-500 transition mb-10">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            All Programs
        </a>

        <div class="grid lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-3">{{ $program['tagline'] }}</p>
                <h1 class="font-serif text-3xl md:text-4xl text-navy-500 leading-tight mb-6">{{ $program['title'] }}</h1>
                <p class="text-slate-500 leading-relaxed mb-10">{{ $program['desc'] }}</p>

                {{-- Ideal For --}}
                <div class="mb-10">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-4">Ideal For</p>
                    <ul class="space-y-2">
                        @foreach($program['ideal_for'] as $item)
                            <li class="flex items-start gap-3">
                                <svg class="w-4 h-4 text-gold-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.5 12.75l6 6 9-13.5"/></svg>
                                <span class="text-sm text-slate-600">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- What's Included --}}
                <div class="border border-slate-200 bg-white p-6 mb-10">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-4">What's Included</p>
                    <ul class="space-y-3">
                        @foreach($program['includes'] as $item)
                            <li class="flex items-start gap-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-gold-500 flex-shrink-0 mt-2"></span>
                                <span class="text-sm text-slate-600">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Outcomes --}}
                <div class="mb-10">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-4">Expected Outcomes</p>
                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach($program['outcomes'] as $outcome)
                            <div class="border-l-2 border-gold-500 pl-4">
                                <p class="text-sm text-slate-700">{{ $outcome }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div>
                <div class="border border-slate-200 bg-white p-6 sticky top-8">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-4">Program Details</p>
                    <dl class="space-y-4 mb-6">
                        <div>
                            <dt class="text-xs text-slate-400">Duration</dt>
                            <dd class="text-sm text-navy-500 font-medium">{{ $program['duration'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-400">Format</dt>
                            <dd class="text-sm text-navy-500">{{ $program['format'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-400">Investment</dt>
                            <dd class="text-lg text-navy-500 font-serif font-semibold">{{ $program['price'] }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('booking') }}" class="block w-full px-6 py-3 bg-navy-500 text-cream-100 text-sm font-medium text-center hover:bg-gold-500 transition mb-3">Book a Discovery Call</a>
                    <p class="text-xs text-slate-400 text-center">Free · 30 minutes · No obligation</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Other Programs --}}
    @if(count($others))
        <section class="border-t border-slate-200/60">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-6">Other Programs</p>
                <div class="grid sm:grid-cols-3 gap-4">
                    @foreach($others as $slug => $o)
                        <a href="{{ route('coaching.show', $slug) }}" class="group border border-slate-200 p-5 bg-white hover:border-gold-400 transition">
                            <h3 class="font-serif text-base text-navy-500 group-hover:text-gold-600 transition mb-1">{{ $o['title'] }}</h3>
                            <p class="text-xs text-slate-400">{{ $o['duration'] }} · {{ $o['price'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

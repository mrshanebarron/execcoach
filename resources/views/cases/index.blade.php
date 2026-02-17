@extends('layouts.app')
@section('title', 'Case Studies')
@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-2xl mb-14">
            <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-3">Case Studies</p>
            <h1 class="font-serif text-4xl md:text-5xl text-navy-500 leading-tight mb-4">Real leaders, real outcomes</h1>
            <p class="text-slate-500 leading-relaxed">Every engagement is confidential. These case studies are shared with permission, with identifying details changed to protect privacy.</p>
        </div>

        <div class="space-y-6">
            @foreach($cases as $slug => $c)
                <a href="{{ route('cases.show', $slug) }}" class="group block border border-slate-200 bg-white p-6 md:p-8 hover:border-gold-400 transition">
                    <div class="flex items-start justify-between gap-6">
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-xs uppercase tracking-widest text-gold-500">{{ $c['industry'] }}</span>
                                <span class="text-xs text-slate-300">·</span>
                                <span class="text-xs text-slate-400">{{ $c['program'] }}</span>
                            </div>
                            <h2 class="font-serif text-2xl text-navy-500 group-hover:text-gold-600 transition mb-2">{{ $c['title'] }}</h2>
                            <p class="text-sm text-slate-500 mb-3">{{ $c['subtitle'] }}</p>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gold-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
                                <span class="text-sm font-medium text-navy-500">{{ $c['results'][0] }}</span>
                            </div>
                        </div>
                        <svg class="w-5 h-5 text-slate-300 group-hover:text-gold-500 group-hover:translate-x-1 transition-all flex-shrink-0 mt-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endsection

@extends('layouts.app')
@section('title', $post['title'])
@section('content')
    <article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-navy-500 transition mb-10">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            All Insights
        </a>

        <div class="flex items-center gap-3 mb-4">
            <span class="text-xs uppercase tracking-widest text-gold-500">{{ $post['category'] }}</span>
            <span class="text-xs text-slate-300">·</span>
            <span class="text-xs text-slate-400">{{ $post['read_time'] }} read</span>
        </div>

        <h1 class="font-serif text-3xl md:text-4xl text-navy-500 leading-tight mb-3">{{ $post['title'] }}</h1>
        <p class="text-sm text-slate-400 mb-10">{{ $post['date'] }}</p>

        <div class="space-y-6">
            @foreach($post['content'] as $para)
                <p class="text-slate-600 leading-relaxed">{{ $para }}</p>
            @endforeach
        </div>
    </article>

    <section class="border-t border-slate-200/60">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12 text-center">
            <p class="font-serif text-xl text-navy-500 mb-3">Want to explore this further?</p>
            <p class="text-sm text-slate-500 mb-6">A discovery call is the first step toward leading differently.</p>
            <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-navy-500 text-cream-100 text-sm font-medium hover:bg-gold-500 transition">
                Book a Discovery Call
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </section>
@endsection

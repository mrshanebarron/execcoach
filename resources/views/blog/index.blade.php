@extends('layouts.app')
@section('title', 'Insights')
@section('content')
    <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="mb-14">
            <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-3">Insights</p>
            <h1 class="font-serif text-4xl md:text-5xl text-navy-500 leading-tight mb-4">Writing on leadership, coaching, and the work behind the work</h1>
        </div>

        <div class="space-y-0">
            @foreach($posts as $post)
                <a href="{{ route('blog.show', $post['slug']) }}" class="group block py-8 {{ !$loop->last ? 'border-b border-slate-200/60' : '' }}">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="text-xs uppercase tracking-widest text-gold-500">{{ $post['category'] }}</span>
                        <span class="text-xs text-slate-300">·</span>
                        <span class="text-xs text-slate-400">{{ $post['read_time'] }} read</span>
                    </div>
                    <h2 class="font-serif text-2xl text-navy-500 group-hover:text-gold-600 transition mb-2">{{ $post['title'] }}</h2>
                    <p class="text-sm text-slate-500 leading-relaxed mb-3">{{ $post['excerpt'] }}</p>
                    <p class="text-xs text-slate-400">{{ $post['date'] }}</p>
                </a>
            @endforeach
        </div>
    </section>
@endsection

@extends('layouts.app')
@section('title', 'Book a Session')
@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-2xl mb-14">
            <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-3">Booking</p>
            <h1 class="font-serif text-4xl md:text-5xl text-navy-500 leading-tight mb-4">Schedule a session</h1>
            <p class="text-slate-500 leading-relaxed">All conversations are confidential. Choose a session type and time that works for you.</p>
        </div>

        {{-- Session Types --}}
        <div class="mb-14" x-data="{ selected: 0 }">
            <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-6">Session Type</p>
            <div class="grid sm:grid-cols-3 gap-4">
                @foreach($sessionTypes as $i => $type)
                    <button @click="selected = {{ $i }}" :class="selected === {{ $i }} ? 'border-gold-500 bg-gold-50' : 'border-slate-200 bg-white hover:border-slate-300'" class="text-left border p-5 transition">
                        <h3 class="font-serif text-lg text-navy-500 mb-1">{{ $type['name'] }}</h3>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-xs text-slate-400">{{ $type['duration'] }}</span>
                            <span class="text-xs text-slate-300">·</span>
                            <span class="text-sm font-medium {{ $type['price'] === 'Free' ? 'text-gold-600' : 'text-navy-500' }}">{{ $type['price'] }}</span>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed">{{ $type['desc'] }}</p>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Availability --}}
        <div class="grid lg:grid-cols-2 gap-12">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-6">Weekly Availability (PT)</p>
                <div class="space-y-4">
                    @foreach($slots as $slot)
                        <div class="border border-slate-200 bg-white p-4">
                            <p class="text-sm text-navy-500 font-medium mb-3">{{ $slot['day'] }}</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($slot['times'] as $time)
                                    <button class="px-3 py-1.5 border border-slate-200 text-xs text-slate-600 hover:border-gold-400 hover:text-gold-600 transition">{{ $time }}</button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-6">Your Information</p>
                <form class="border border-slate-200 bg-white p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">Full Name</label>
                            <input type="text" class="w-full px-4 py-2.5 border border-slate-200 text-sm text-navy-500 focus:outline-none focus:border-gold-500 transition">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">Email</label>
                            <input type="email" class="w-full px-4 py-2.5 border border-slate-200 text-sm text-navy-500 focus:outline-none focus:border-gold-500 transition">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">Company & Title</label>
                            <input type="text" class="w-full px-4 py-2.5 border border-slate-200 text-sm text-navy-500 focus:outline-none focus:border-gold-500 transition">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">What brings you to coaching?</label>
                            <textarea rows="4" class="w-full px-4 py-2.5 border border-slate-200 text-sm text-navy-500 focus:outline-none focus:border-gold-500 transition resize-none"></textarea>
                        </div>
                    </div>
                    <button type="button" class="w-full mt-6 px-6 py-3 bg-navy-500 text-cream-100 text-sm font-medium hover:bg-gold-500 transition">Confirm Booking</button>
                    <p class="text-xs text-slate-400 text-center mt-3">You'll receive a confirmation email with calendar invite.</p>
                </form>
            </div>
        </div>
    </section>
@endsection

@extends('layouts.app')
@section('title', 'Contact')
@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-gold-500 font-medium mb-3">Contact</p>
                <h1 class="font-serif text-4xl text-navy-500 leading-tight mb-6">Let's talk</h1>
                <p class="text-slate-500 leading-relaxed mb-10">Whether you're ready to start coaching, exploring options for your organization, or have a question — I'd like to hear from you.</p>

                <div class="space-y-6 mb-10">
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-1">Email</p>
                        <p class="text-sm text-navy-500">alden@aldenblake.com</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-1">Based in</p>
                        <p class="text-sm text-navy-500">San Francisco Bay Area, CA</p>
                        <p class="text-xs text-slate-400">Working with clients globally via video</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-1">Response Time</p>
                        <p class="text-sm text-navy-500">Within 24 hours on business days</p>
                    </div>
                </div>

                {{-- FAQs --}}
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-4">Common Questions</p>
                    <div class="space-y-0" x-data="{ open: null }">
                        @foreach($faqs as $i => $faq)
                            <div class="border-b border-slate-200/60">
                                <button @click="open = open === {{ $i }} ? null : {{ $i }}" class="w-full flex items-center justify-between py-4 text-left">
                                    <span class="text-sm text-navy-500 font-medium pr-4">{{ $faq['q'] }}</span>
                                    <svg :class="open === {{ $i }} ? 'rotate-45' : ''" class="w-4 h-4 text-slate-400 transition-transform flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                </button>
                                <div x-show="open === {{ $i }}" x-collapse x-cloak>
                                    <p class="text-sm text-slate-500 leading-relaxed pb-4">{{ $faq['a'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="border border-slate-200 bg-white p-6 md:p-8">
                <form>
                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">Name</label>
                            <input type="text" class="w-full px-4 py-2.5 border border-slate-200 text-sm text-navy-500 focus:outline-none focus:border-gold-500 transition">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">Email</label>
                            <input type="email" class="w-full px-4 py-2.5 border border-slate-200 text-sm text-navy-500 focus:outline-none focus:border-gold-500 transition">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">Topic</label>
                            <select class="w-full px-4 py-2.5 border border-slate-200 text-sm text-navy-500 focus:outline-none focus:border-gold-500 transition">
                                <option value="">Select a topic</option>
                                <option>Individual coaching inquiry</option>
                                <option>Organizational / team coaching</option>
                                <option>Speaking engagement</option>
                                <option>Media / press</option>
                                <option>General question</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1.5">Message</label>
                            <textarea rows="5" class="w-full px-4 py-2.5 border border-slate-200 text-sm text-navy-500 focus:outline-none focus:border-gold-500 transition resize-none"></textarea>
                        </div>
                    </div>
                    <button type="button" class="w-full mt-6 px-6 py-3 bg-navy-500 text-cream-100 text-sm font-medium hover:bg-gold-500 transition">Send Message</button>
                </form>
            </div>
        </div>
    </section>
@endsection

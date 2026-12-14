@extends('layouts.app')

@section('title', 'homely. — Home Services in Istanbul')

@section('content')
@php
    $categoryVisuals = [
        'Plumbing' => ['photo' => 'photo-1607472586893-edb57bdc0e39', 'icon' => '🔧', 'copy' => 'Leaks, faucets and pipe repairs'],
        'Electrical' => ['photo' => 'photo-1621905251189-08b45d6a269e', 'icon' => '⚡', 'copy' => 'Safe electrical work at home'],
        'Cleaning' => ['photo' => 'photo-1581578731548-c64695cc6952', 'icon' => '✨', 'copy' => 'A fresher, cleaner home'],
        'HVAC' => ['photo' => 'photo-1621905251918-48416bd8575a', 'icon' => '❄️', 'copy' => 'Heating and cooling solutions'],
        'Painting' => ['photo' => 'photo-1562259949-e8e7689d7828', 'icon' => '🎨', 'copy' => 'Give your walls a new look'],
        'Handyman' => ['photo' => 'photo-1581783898377-1c85bf937 materiales', 'icon' => '🛠️', 'copy' => 'Repairs and everyday fixes'],
    ];
@endphp

<section class="relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-14 lg:pt-20 lg:pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full bg-teal-50 text-teal-800 border border-teal-100 px-3 py-1.5 text-xs font-bold mb-6">
                    <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                    ISTANBUL · 39 DISTRICTS COVERED
                </div>
                <h1 class="font-extrabold tracking-tight text-slate-900 text-4xl sm:text-5xl lg:text-6xl leading-[1.12] max-w-3xl">
                    Find reliable home services <span class="text-teal-600">easily.</span>
                </h1>
                <p class="mt-5 text-base sm:text-lg leading-8 text-slate-600 max-w-2xl">
                    Browse trusted local professionals, compare upfront prices, read reviews, and book the right help for your home.
                </p>

                <form method="GET" action="{{ route('home') }}#services" class="mt-8 max-w-2xl bg-white rounded-2xl border border-slate-200 shadow-lg shadow-slate-200/60 p-2 flex flex-col sm:flex-row gap-2">
                    <label class="flex-1 flex items-center gap-3 px-3 py-2">
                        <svg class="w-5 h-5 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
                        <input name="search" value="{{ $search }}" placeholder="Search plumbing, cleaning, electrical..." class="w-full outline-none text-sm text-slate-800 placeholder:text-slate-400">
                    </label>
                    @if($category)
                        <input type="hidden" name="category" value="{{ $category }}">
                    @endif
                    <button class="rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm px-7 py-3 transition">Explore services <span class="ml-1">→</span></button>
                </form>

                <div class="mt-5 flex flex-wrap items-center gap-2 text-xs">
                    <span class="text-slate-500 font-semibold mr-1">Popular:</span>
                    @foreach($categories->take(4) as $cat)
                        <a href="{{ route('home', ['category' => $cat]) }}#services" class="rounded-full bg-white border border-slate-200 px-3 py-1.5 text-slate-600 hover:border-teal-500 hover:text-teal-700 transition">{{ $cat }}</a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="relative rounded-[2rem] bg-gradient-to-br from-teal-50 via-emerald-50 to-white border border-teal-100 p-6 sm:p-8 shadow-xl shadow-teal-900/5">
                    <div class="absolute -top-5 -right-4 w-24 h-24 rounded-full bg-orange-100/70 blur-2xl"></div>
                    <div class="relative rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-teal-700">Your home, in good hands</p>
                                <h2 class="text-xl font-extrabold text-slate-900 mt-1">Trusted professionals</h2>
                            </div>
                            <div class="w-12 h-12 rounded-2xl bg-teal-50 flex items-center justify-center text-2xl">🏡</div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                                <span class="w-10 h-10 rounded-xl bg-teal-100 flex items-center justify-center">✓</span>
                                <div><p class="text-sm font-bold text-slate-800">Verified specialists</p><p class="text-xs text-slate-500">Quality help you can trust</p></div>
                            </div>
                            <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                                <span class="w-10 h-10 rounded-xl bg-orange-100 flex items-center justify-center">₺</span>
                                <div><p class="text-sm font-bold text-slate-800">Transparent pricing</p><p class="text-xs text-slate-500">Know the price before booking</p></div>
                            </div>
                            <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                                <span class="w-10 h-10 rounded-xl bg-sky-100 flex items-center justify-center">⌖</span>
                                <div><p class="text-sm font-bold text-slate-800">Across Istanbul</p><p class="text-xs text-slate-500">Find help in your district</p></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 mt-5 pt-5 border-t border-slate-100">
                            <div><p class="text-2xl font-extrabold text-slate-900">4.9 <span class="text-amber-400">★</span></p><p class="text-xs text-slate-500">Average rating</p></div>
                            <div><p class="text-2xl font-extrabold text-teal-700">39</p><p class="text-xs text-slate-500">Istanbul districts</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white border-y border-slate-100 py-12" id="categories">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-7">
            <div><p class="text-xs font-bold uppercase tracking-widest text-teal-700">What do you need?</p><h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Browse by category</h2><p class="text-sm text-slate-500 mt-2">Choose a service and find the right professional.</p></div>
            <a href="#services" class="text-sm font-bold text-teal-700 hover:text-teal-800">View all services →</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($categories as $cat)
                @php($visual = $categoryVisuals[$cat] ?? ['photo' => 'photo-1581578731548-c64695cc6952', 'icon' => '🏠', 'copy' => 'Professional help for your home'])
                <a href="{{ route('home', ['category' => $cat]) }}#services" class="group rounded-2xl overflow-hidden border border-slate-200 bg-white hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/70 transition duration-200">
                    <div class="h-40 relative overflow-hidden bg-slate-100">
                        <img src="https://images.unsplash.com/{{ $visual['photo'] }}?auto=format&fit=crop&w=900&q=80" alt="{{ $cat }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/50 to-transparent"></div>
                        <span class="absolute bottom-4 left-4 text-3xl">{{ $visual['icon'] }}</span>
                    </div>
                    <div class="p-5 flex items-center justify-between">
                        <div><h3 class="font-extrabold text-slate-900">{{ $cat }}</h3><p class="text-xs text-slate-500 mt-1">{{ $visual['copy'] }}</p></div>
                        <span class="w-9 h-9 rounded-full bg-teal-50 text-teal-700 flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition">→</span>
                    </div>
                </a>
            @empty
                <p class="col-span-full text-sm text-slate-500">Service categories will appear here once they are added.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14" id="services">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-7">
        <div><p class="text-xs font-bold uppercase tracking-widest text-teal-700">Hand-picked for you</p><h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Top home services</h2><p class="text-sm text-slate-500 mt-2">Compare services, ratings and starting prices.</p></div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('home', array_filter(['search' => $search])) }}#services" class="px-3 py-2 rounded-full text-xs font-bold {{ $category ? 'bg-white border border-slate-200 text-slate-600' : 'bg-teal-600 text-white' }}">All</a>
            @foreach($categories as $cat)
                <a href="{{ route('home', array_filter(['search' => $search, 'category' => $cat])) }}#services" class="px-3 py-2 rounded-full text-xs font-bold {{ $category === $cat ? 'bg-teal-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:border-teal-500' }}">{{ $cat }}</a>
            @endforeach
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($services as $service)
            <article class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition flex flex-col">
                <div class="flex items-center justify-between mb-4"><span class="text-xs font-semibold text-slate-500">{{ $service->category }}</span><span class="rounded-lg bg-amber-50 text-amber-700 px-2 py-1 text-xs font-bold">★ {{ number_format((float)$service->rating, 1) }}</span></div>
                <div class="h-40 rounded-xl bg-gradient-to-br from-teal-50 to-slate-100 flex items-center justify-center mb-4"><span class="text-5xl">{{ $categoryVisuals[$service->category]['icon'] ?? '🏠' }}</span></div>
                <h3 class="font-extrabold text-slate-900 text-lg">{{ $service->name }}</h3>
                <p class="text-sm text-slate-500 mt-2 mb-5 flex-grow">{{ $service->description }}</p>
                <div class="border-t border-slate-100 pt-4 flex items-center justify-between"><div><p class="text-[11px] text-slate-400">Starting from</p><p class="text-xl font-extrabold text-slate-900">${{ number_format((float)$service->price, 0) }}</p></div><a href="{{ route('service.details', ['id' => $service->id]) }}" class="rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold px-4 py-3 transition">Book now →</a></div>
            </article>
        @empty
            <p class="col-span-full rounded-2xl bg-white border border-slate-200 p-8 text-center text-sm text-slate-500">No services found. Try another search or category.</p>
        @endforelse
    </div>
</section>
@endsection

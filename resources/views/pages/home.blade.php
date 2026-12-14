@extends('layouts.app')

@section('title', 'homely. — Home Services Booking Platform (Istanbul)')

@section('content')
@php
    $visuals = [
        'Plumbing' => ['icon' => 'droplets', 'photo' => 'photo-1585704032915-c3400ca199e7'],
        'Electrical' => ['icon' => 'zap', 'photo' => 'photo-1621905251189-08b45d6a269e'],
        'Cleaning' => ['icon' => 'sparkles', 'photo' => 'photo-1581578731548-c64695cc6952'],
        'HVAC' => ['icon' => 'wind', 'photo' => 'photo-1581094288338-2314dddb7ece'],
        'HVAC & Boiler' => ['icon' => 'wind', 'photo' => 'photo-1581094288338-2314dddb7ece'],
        'Landscape Design' => ['icon' => 'trees', 'photo' => 'photo-1558904541-efa843a96f01'],
        'Painting' => ['icon' => 'paintbrush', 'photo' => 'photo-1562259949-e8e7689d7828'],
        'Painting & Handyman' => ['icon' => 'paintbrush', 'photo' => 'photo-1562259949-e8e7689d7828'],
        'Handyman' => ['icon' => 'wrench', 'photo' => 'photo-1581783898377-1c85bf937f9'],
    ];
    $activeServices = $services;
    $categoryCounts = $categories->mapWithKeys(fn ($cat) => [$cat => $activeServices->where('category', $cat)->count()]);
@endphp

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-soft p-6 sm:p-10 mb-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-50 dark:bg-teal-950 text-teal-700 dark:text-teal-300 text-xs font-bold tracking-wide uppercase mb-4">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                    Istanbul • 39 Districts Covered
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight mb-4">
                    Find Reliable Home Services Easily
                </h1>
                <p class="text-slate-600 dark:text-slate-400 text-base sm:text-lg max-w-2xl mb-6">
                    Browse verified multilingual specialists across Istanbul, compare transparent upfront prices, read real reviews, and book in seconds.
                </p>
                <form method="GET" action="{{ route('home') }}#services" class="flex flex-col sm:flex-row gap-3 max-w-2xl">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
                        <input name="search" value="{{ $search }}" placeholder="Search plumbing, electrical, cleaning, landscape..."
                            class="w-full pl-11 pr-4 py-3.5 rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-teal-500/30 focus:border-teal-600 text-sm transition">
                    </div>
                    @if($category)<input type="hidden" name="category" value="{{ $category }}">@endif
                    <button class="px-6 py-3.5 rounded-2xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm shadow-sm transition flex items-center justify-center gap-2">
                        <span>Explore Services</span><i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
            <div class="lg:col-span-4">
                <div class="rounded-2xl bg-gradient-to-br from-teal-50 to-emerald-50/70 dark:from-slate-800 dark:to-slate-800/80 border border-teal-100 dark:border-slate-700 p-6 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-white dark:bg-slate-900 shadow-sm flex items-center justify-center text-teal-700 mx-auto mb-3">
                        <i data-lucide="sparkles" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Verified Professionals</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mb-4">Multilingual technicians (EN, TR, AR) with upfront pricing and legal booking records.</p>
                    <div class="grid grid-cols-2 gap-3 pt-3 border-t border-teal-200/60 dark:border-slate-700">
                        <div class="bg-white/80 dark:bg-slate-900/70 rounded-xl p-2.5">
                            <div class="text-lg font-extrabold text-slate-900 dark:text-white">4.9 ★</div>
                            <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Avg. Rating</div>
                        </div>
                        <div class="bg-white/80 dark:bg-slate-900/70 rounded-xl p-2.5">
                            <div class="text-lg font-extrabold text-teal-700">~8 min</div>
                            <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Avg. Response</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-end justify-between gap-4 mb-5">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">Browse by Category</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Select a category to view available services, ratings, and prices.</p>
        </div>
        <a href="#services" class="text-sm font-bold text-teal-700 hover:underline flex items-center gap-1 shrink-0">View all <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        @forelse($categories as $cat)
            @php
                $visual = $visuals[$cat] ?? ['icon' => 'house', 'photo' => 'photo-1581578731548-c64695cc6952'];
                $count = $categoryCounts[$cat] ?? 0;
                $minPrice = $services->where('category', $cat)->min('price');
            @endphp
            <a href="{{ route('home', ['category' => $cat]) }}#services" class="group bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-card hover:shadow-soft hover:border-teal-600 overflow-hidden transition">
                <div class="relative h-40 overflow-hidden bg-gradient-to-br from-teal-700 to-slate-800">
                    <img src="https://images.unsplash.com/{{ $visual['photo'] }}?auto=format&fit=crop&w=800&q=80" onerror="this.style.display='none'" alt="{{ $cat }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/75 via-slate-900/20 to-transparent"></div>
                    <div class="absolute top-3.5 left-3.5 w-10 h-10 rounded-2xl bg-white/95 text-teal-700 flex items-center justify-center shadow-sm"><i data-lucide="{{ $visual['icon'] }}" class="w-5 h-5"></i></div>
                    <div class="absolute bottom-3.5 left-4 right-4 flex items-end justify-between text-white">
                        <h3 class="text-lg font-extrabold leading-tight">{{ $cat }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur text-[11px] font-bold">{{ $count }} service{{ $count === 1 ? '' : 's' }}</span>
                    </div>
                </div>
                <div class="px-4 py-3 flex items-center justify-between text-xs">
                    <span class="text-slate-500 dark:text-slate-400 font-medium">
                        @if($minPrice !== null) Starting from <strong class="text-slate-900 dark:text-white">${{ number_format((float)$minPrice, 0) }}</strong> @else Browse services @endif
                    </span>
                    <span class="font-bold text-teal-700 flex items-center gap-1 group-hover:translate-x-0.5 transition">Explore <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i></span>
                </div>
            </a>
        @empty
            <p class="col-span-full text-sm text-slate-500">No service categories are available yet.</p>
        @endforelse
    </div>

    <div class="flex items-end justify-between gap-4 mb-5" id="services">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">Top-Rated Providers Near You</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Browse specialists and book the service you need.</p>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($services as $service)
            @php($visual = $visuals[$service->category] ?? ['icon' => 'house', 'photo' => 'photo-1581578731548-c64695cc6952'])
            <article class="group bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-card hover:shadow-soft hover:border-teal-600 overflow-hidden flex flex-col transition">
                <div class="relative h-44 bg-slate-200 dark:bg-slate-800 overflow-hidden">
                    <img src="https://images.unsplash.com/{{ $visual['photo'] }}?auto=format&fit=crop&w=800&q=80" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-slate-900/75 text-white text-[11px] font-bold flex items-center gap-1"><i data-lucide="badge-check" class="w-3.5 h-3.5 text-teal-400"></i> Verified</span>
                    <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-white/95 text-teal-700 text-[11px] font-bold">{{ $service->category }}</span>
                </div>
                <div class="p-4 flex-1">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-2">{{ $service->name }}</h3>
                    <p class="text-xs leading-5 text-slate-500 dark:text-slate-400 line-clamp-2">{{ $service->description }}</p>
                </div>
                <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <div>
                        <div class="text-lg font-extrabold text-slate-900 dark:text-white">${{ number_format((float)$service->price, 0) }}</div>
                        <div class="text-[11px] text-slate-500">Starting price</div>
                    </div>
                    <div class="flex items-center gap-1 text-xs font-bold text-slate-700 dark:text-slate-200 mr-2"><i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i>{{ number_format((float)$service->rating, 1) }}</div>
                    <a href="{{ route('service.details', ['id' => $service->id]) }}" class="px-4 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold transition">View & Book</a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-12 text-center text-sm text-slate-500">No services match your search. Try another term or category.</div>
        @endforelse
    </div>
</section>
@endsection

@push('scripts')
<script>if (window.lucide) lucide.createIcons();</script>
@endpush

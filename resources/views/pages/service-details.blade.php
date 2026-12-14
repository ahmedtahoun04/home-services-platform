@extends('layouts.app')

@section('title', $service->name . ' - Homely')

@section('content')
@php
    $servicePhotos = [
        'Home Plumbing Repair' => 'photo-1585704032915-c3400ca199e7',
        'Electrical Repairs' => 'photo-1621905251189-08b45d6a269e',
        'Home Cleaning' => 'photo-1581578731548-c64695cc6952',
        'AC & Heating Service' => 'photo-1581094288338-2314dddb7ece',
        'Drain & Pipe Cleaning' => 'photo-1607472586893-edb57bdc0e39',
        'Deep Home Cleaning' => 'photo-1527515637462-cff94eecc1ac',
    ];
    $servicePhoto = $servicePhotos[$service->name] ?? match ($service->category) {
        'Plumbing' => 'photo-1585704032915-c3400ca199e7',
        'Electrical' => 'photo-1621905251189-08b45d6a269e',
        'Cleaning' => 'photo-1581578731548-c64695cc6952',
        'HVAC' => 'photo-1581094288338-2314dddb7ece',
        default => 'photo-1581578731548-c64695cc6952',
    };
@endphp
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fade-in">
    <a href="{{ route('home') }}#providers" class="inline-flex items-center gap-1.5 text-sm font-bold text-homely-teal hover:underline mb-5"><i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Services Directory</a>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 space-y-6">
            <article class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-soft overflow-hidden">
                <div class="h-56 sm:h-64 relative bg-gradient-to-br from-teal-800 to-slate-900">
                    <img src="{{ $service->image_path ? asset('storage/'.$service->image_path) : 'https://images.unsplash.com/'.$servicePhoto.'?auto=format&fit=crop&w=1400&q=85' }}" alt="{{ $service->name }}" loading="eager" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/10 to-transparent"></div>
                    <div class="absolute bottom-5 left-5 right-5 text-white">
                        <div class="flex items-center gap-2 mb-2"><span class="px-2.5 py-1 rounded-full bg-white/15 backdrop-blur text-xs font-bold">{{ $service->category }}</span><span class="flex items-center gap-1 text-xs font-bold"><i data-lucide="badge-check" class="w-4 h-4 text-teal-300"></i> Verified professional</span></div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold">{{ $service->name }}</h1>
                    </div>
                </div>
                <div class="p-5 sm:p-6">
                    <div class="flex flex-wrap items-center gap-4 text-sm mb-5">
                        <span class="flex items-center gap-1.5 font-bold text-slate-800 dark:text-slate-100"><i data-lucide="star" class="w-4 h-4 fill-amber-400 text-amber-400"></i>{{ number_format((float)$service->rating,1) }} <span class="text-slate-400 font-medium">Rating</span></span>
                        <span class="flex items-center gap-1.5 text-slate-500 dark:text-slate-400"><i data-lucide="map-pin" class="w-4 h-4 text-homely-teal"></i> Istanbul, Türkiye</span>
                        <span class="flex items-center gap-1.5 text-slate-500 dark:text-slate-400"><i data-lucide="languages" class="w-4 h-4 text-homely-teal"></i> EN · TR · AR</span>
                    </div>
                    <h2 class="text-lg font-extrabold text-slate-900 dark:text-white mb-2">About this service</h2>
                    <p class="text-sm leading-7 text-slate-600 dark:text-slate-400">{{ $service->description ?: 'Professional home service delivered by a trusted local specialist.' }}</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-6">
                        <div class="rounded-2xl bg-slate-50 dark:bg-slate-800 p-3"><i data-lucide="shield-check" class="w-5 h-5 text-homely-teal mb-2"></i><div class="text-xs font-bold text-slate-800 dark:text-white">Verified</div><div class="text-[11px] text-slate-500">Trusted service</div></div>
                        <div class="rounded-2xl bg-slate-50 dark:bg-slate-800 p-3"><i data-lucide="wallet" class="w-5 h-5 text-homely-teal mb-2"></i><div class="text-xs font-bold text-slate-800 dark:text-white">Fixed price</div><div class="text-[11px] text-slate-500">Upfront pricing</div></div>
                        <div class="rounded-2xl bg-slate-50 dark:bg-slate-800 p-3"><i data-lucide="clock-3" class="w-5 h-5 text-homely-teal mb-2"></i><div class="text-xs font-bold text-slate-800 dark:text-white">Flexible slots</div><div class="text-[11px] text-slate-500">Choose your time</div></div>
                    </div>
                </div>
            </article>
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-card p-5 sm:p-6">
                <h2 class="text-lg font-extrabold text-slate-900 dark:text-white mb-4">Service information</h2>
                <div class="divide-y divide-slate-100 dark:divide-slate-800 text-sm">
                    <div class="py-3 flex justify-between gap-4"><span class="text-slate-500">Category</span><strong class="text-slate-800 dark:text-slate-200">{{ $service->category }}</strong></div>
                    <div class="py-3 flex justify-between gap-4"><span class="text-slate-500">Service area</span><strong class="text-slate-800 dark:text-slate-200">All Istanbul</strong></div>
                    <div class="py-3 flex justify-between gap-4"><span class="text-slate-500">Starting price</span><strong class="text-homely-teal text-lg">${{ number_format((float)$service->price,2) }}</strong></div>
                </div>
            </div>
        </div>
        <aside class="lg:col-span-5 lg:sticky lg:top-24"><x-booking-form :service="$service" /></aside>
    </div>
</section>
@endsection

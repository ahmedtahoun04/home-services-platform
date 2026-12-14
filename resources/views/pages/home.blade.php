@extends('layouts.app')

@section('title', 'homely. — Home Services Booking Platform (Istanbul)')

@section('content')
@php
    $districts = ['Adalar','Arnavutköy','Ataşehir','Avcılar','Bağcılar','Bahçelievler','Bakırköy','Başakşehir','Bayrampaşa','Beşiktaş','Beykoz','Beylikdüzü','Beyoğlu','Büyükçekmece','Çatalca','Çekmeköy','Esenler','Esenyurt','Eyüpsultan','Fatih','Gaziosmanpaşa','Güngören','Kadıköy','Kağıthane','Kartal','Küçükçekmece','Maltepe','Pendik','Sancaktepe','Sarıyer','Silivri','Şile','Şişli','Sultanbeyli','Sultangazi','Tuzla','Ümraniye','Üsküdar','Zeytinburnu'];
    $categoryCards = [
        ['name'=>'Plumbing','icon'=>'droplets','photo'=>'photo-1585704032915-c3400ca199e7'],
        ['name'=>'Electrical','icon'=>'zap','photo'=>'photo-1621905251189-08b45d6a269e'],
        ['name'=>'Cleaning','icon'=>'sparkles','photo'=>'photo-1581578731548-c64695cc6952'],
        ['name'=>'HVAC & Boiler','icon'=>'wind','photo'=>'photo-1581094288338-2314dddb7ece'],
        ['name'=>'Landscape Design','icon'=>'trees','photo'=>'photo-1558904541-efa843a96f01'],
        ['name'=>'Painting & Handyman','icon'=>'paintbrush','photo'=>'photo-1562259949-e8e7689d7828'],
    ];
    $activeServices = $services;
    // Match each seeded service to a photo that represents its actual job.
    $servicePhotos = [
        'Home Plumbing Repair' => 'photo-1585704032915-c3400ca199e7',
        'Electrical Repairs' => 'photo-1621905251189-08b45d6a269e',
        'Home Cleaning' => 'photo-1581578731548-c64695cc6952',
        'AC & Heating Service' => 'photo-1581094288338-2314dddb7ece',
        'Drain & Pipe Cleaning' => 'photo-1607472586893-edb57bdc0e39',
        'Deep Home Cleaning' => 'photo-1527515637462-cff94eecc1ac',
    ];
    $categoryPhotos = [
        'Plumbing' => 'photo-1585704032915-c3400ca199e7',
        'Electrical' => 'photo-1621905251189-08b45d6a269e',
        'Cleaning' => 'photo-1581578731548-c64695cc6952',
        'HVAC' => 'photo-1581094288338-2314dddb7ece',
    ];
@endphp

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fade-in">
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-soft p-6 sm:p-10 mb-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-homely-tealSoft dark:bg-teal-950 text-homely-teal text-xs font-bold tracking-wide uppercase mb-4">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Istanbul • 39 Districts Covered
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight mb-4">Find Reliable Home Services Easily</h1>
                <p class="text-slate-600 dark:text-slate-400 text-base sm:text-lg max-w-2xl mb-6">Browse verified multilingual specialists across Istanbul, compare transparent upfront prices, read real reviews, and book in seconds.</p>
                <form method="GET" action="{{ route('home') }}" class="flex flex-col sm:flex-row gap-3 max-w-2xl">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
                        <input name="search" value="{{ $search }}" placeholder="Search plumbing, electrical, cleaning, landscape..." class="w-full pl-11 pr-4 py-3.5 rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-teal-500/30 focus:border-homely-teal text-sm transition">
                    </div>
                    @if($category)<input type="hidden" name="category" value="{{ $category }}">@endif
                    <button class="px-6 py-3.5 rounded-2xl bg-homely-teal hover:bg-homely-tealHover text-white font-bold text-sm shadow-sm transition flex items-center justify-center gap-2"><span>Explore Services</span><i data-lucide="arrow-right" class="w-4 h-4"></i></button>
                </form>
            </div>
            <div class="lg:col-span-4">
                <div class="rounded-2xl bg-gradient-to-br from-teal-50 to-emerald-50/70 dark:from-slate-800 dark:to-slate-800/80 border border-teal-100 dark:border-slate-700 p-6 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-white dark:bg-slate-900 shadow-sm flex items-center justify-center text-homely-teal mx-auto mb-3"><i data-lucide="sparkles" class="w-7 h-7"></i></div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Verified Professionals</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mb-4">Multilingual technicians (EN, TR, AR) with upfront pricing and legal booking records.</p>
                    <div class="grid grid-cols-2 gap-3 pt-3 border-t border-teal-200/60 dark:border-slate-700">
                        <div class="bg-white/80 dark:bg-slate-900/70 rounded-xl p-2.5"><div class="text-lg font-extrabold text-slate-900 dark:text-white">4.9 ★</div><div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Avg. Rating</div></div>
                        <div class="bg-white/80 dark:bg-slate-900/70 rounded-xl p-2.5"><div class="text-lg font-extrabold text-homely-teal">~8 min</div><div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Avg. Response</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-end justify-between gap-4 mb-5">
        <div><h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">Browse by Category</h2><p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Select a category to view all verified providers, ratings, languages, and response times.</p></div>
        <a href="#providers" class="text-sm font-bold text-homely-teal hover:underline flex items-center gap-1 shrink-0">View all <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
        @foreach($categoryCards as $card)
            @php($matching = $activeServices->filter(fn($service) => $service->category === $card['name']))
            @php($minPrice = $matching->min('price'))
            <a href="{{ route('home', ['category' => $card['name']]) }}#providers" class="group cursor-pointer bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-card hover:shadow-soft hover:border-homely-teal overflow-hidden transition">
                <div class="relative h-40 overflow-hidden bg-gradient-to-br from-teal-700 to-slate-800">
                    <img src="https://images.unsplash.com/{{ $card['photo'] }}?auto=format&fit=crop&w=800&q=80" onerror="this.style.display='none'" alt="{{ $card['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/75 via-slate-900/20 to-transparent"></div>
                    <div class="absolute top-3.5 left-3.5 w-10 h-10 rounded-2xl bg-white/95 dark:bg-slate-900/90 text-homely-teal flex items-center justify-center shadow-sm"><i data-lucide="{{ $card['icon'] }}" class="w-5 h-5"></i></div>
                    <div class="absolute bottom-3.5 left-4 right-4 flex items-end justify-between text-white"><h3 class="text-lg font-extrabold leading-tight">{{ $card['name'] }}</h3><span class="px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur text-[11px] font-bold">{{ $matching->count() }} pro{{ $matching->count() === 1 ? '' : 's' }}</span></div>
                </div>
                <div class="px-4 py-3 flex items-center justify-between text-xs"><span class="text-slate-500 dark:text-slate-400 font-medium">@if($minPrice !== null) Starting from <strong class="text-slate-900 dark:text-white">${{ number_format((float)$minPrice, 0) }}</strong> @else View all Istanbul @endif</span><span class="font-bold text-homely-teal flex items-center gap-1 group-hover:translate-x-0.5 transition">Explore <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i></span></div>
            </a>
        @endforeach
    </div>

    <div class="flex items-end justify-between gap-4 mb-5" id="providers"><div><h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">Top-Rated Providers Near You</h2><p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Hand-picked specialists ready to book today.</p></div></div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($activeServices as $service)
            <a href="{{ route('service.details', ['id' => $service->id]) }}" class="group cursor-pointer bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-card hover:shadow-soft hover:border-homely-teal overflow-hidden flex flex-col justify-between transition">
                <div class="relative h-44 bg-slate-200 dark:bg-slate-800 overflow-hidden">
                    <img src="{{ $service->image_path ? asset('storage/'.$service->image_path) : 'https://images.unsplash.com/'.($servicePhotos[$service->name] ?? $categoryPhotos[$service->category] ?? 'photo-1581578731548-c64695cc6952').'?auto=format&fit=crop&w=800&q=85' }}" alt="{{ $service->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-slate-900/75 backdrop-blur text-white text-[11px] font-bold flex items-center gap-1"><i data-lucide="badge-check" class="w-3.5 h-3.5 text-teal-400"></i> Verified</span>
                    <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-white/95 dark:bg-slate-900/90 text-homely-teal text-[11px] font-bold flex items-center gap-1 shadow-xs"><i data-lucide="zap" class="w-3 h-3"></i> Available in Istanbul</span>
                </div>
                <div class="p-4"><h3 class="text-sm font-bold text-slate-800 dark:text-slate-200 line-clamp-1 mb-2">{{ $service->name }}</h3><p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2">{{ $service->description }}</p><div class="mt-3 text-[11px] font-semibold text-homely-teal">{{ $service->category }}</div></div>
                <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between"><div class="text-lg font-extrabold text-slate-900 dark:text-white">${{ number_format((float)$service->price, 0) }}</div><div class="flex items-center gap-1 text-xs font-bold text-slate-700 dark:text-slate-200"><i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i><span>{{ number_format((float)$service->rating, 1) }}</span></div></div>
            </a>
        @empty
            <div class="col-span-full bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-12 text-center text-sm text-slate-500">No services match your current search.</div>
        @endforelse
    </div>
</section>
@endsection

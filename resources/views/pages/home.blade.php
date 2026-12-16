@extends('layouts.app')
@section('title', 'Istanbul home services')
@section('content')
<section id="view-home" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fade-in">
  <!-- Active District Filter Banner -->
  <div id="home-district-banner" class="{{ $district ? '' : 'hidden' }} mb-5 rounded-2xl bg-homely-tealSoft dark:bg-teal-950/50 border border-teal-200 dark:border-teal-800 px-4 py-3 flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm">
    <div class="flex items-center gap-2 font-semibold text-teal-900 dark:text-teal-200">
      <i data-lucide="map-pin" class="w-4 h-4 text-homely-teal"></i>
      <span id="home-district-banner-text">Showing services available in {{ $district }}, Istanbul</span>
    </div>
    <button data-url="{{ route('home', ['district'=>'']) }}"  class="px-3 py-1 rounded-lg bg-white dark:bg-slate-800 text-homely-teal font-bold text-xs border border-teal-200 dark:border-teal-700 hover:bg-teal-50 transition">
      Show All Istanbul
    </button>
  </div>

  <!-- Hero Banner -->
  <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-soft p-6 sm:p-10 mb-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-8">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-homely-tealSoft dark:bg-teal-950 text-homely-teal text-xs font-bold tracking-wide uppercase mb-4">
          <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
          Istanbul • 39 Districts Covered
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight text-balance mb-4">
          Find Reliable Home Services Easily
        </h1>
        <p class="text-slate-600 dark:text-slate-400 text-base sm:text-lg max-w-2xl mb-6">
          Compare prices and reviews from local specialists across Istanbul, then book a time that works for you.
        </p>

        <!-- Hero Search -->
        <form action="{{ route('services') }}" class="flex flex-col sm:flex-row gap-3 max-w-2xl">
          <div class="relative flex-1">
            <i data-lucide="search" class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
            <input id="home-search-input" type="text" name="search" maxlength="100" aria-label="Search services"
              placeholder="Search for a service or provider"
              class="w-full pl-11 pr-4 py-3.5 rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-teal-500/30 focus:border-homely-teal text-sm transition" />
          </div>
          <button type="submit" class="px-6 py-3.5 rounded-2xl bg-homely-teal hover:bg-homely-tealHover text-white font-bold text-sm shadow-sm transition flex items-center justify-center gap-2">
            <span>Explore Services</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </button>
        </form>
      </div>

      <!-- Right Highlight Card -->
      <div class="lg:col-span-4">
        <div class="rounded-2xl bg-linear-to-br from-teal-50 to-emerald-50/70 dark:from-slate-800 dark:to-slate-800/80 border border-teal-100 dark:border-slate-700 p-6 text-center">
          <div class="w-14 h-14 rounded-2xl bg-white dark:bg-slate-900 shadow-sm flex items-center justify-center text-homely-teal mx-auto mb-3">
            <i data-lucide="sparkles" class="w-7 h-7"></i>
          </div>
          <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Local Professionals</h3>
          <p class="text-xs text-slate-600 dark:text-slate-400 mb-4">Compare prices and languages, then keep a record of every booking.</p>
          <div class="grid grid-cols-2 gap-3 pt-3 border-t border-teal-200/60 dark:border-slate-700">
            <div class="bg-white/80 dark:bg-slate-900/70 rounded-xl p-2.5">
              <div class="text-lg font-extrabold text-slate-900 dark:text-white">{{ $services->count() ? number_format($services->avg('rating'), 1).' ★' : '—' }}</div>
              <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Avg. Rating</div>
            </div>
            <div class="bg-white/80 dark:bg-slate-900/70 rounded-xl p-2.5">
              <div class="text-lg font-extrabold text-homely-teal">{{ $services->avg('response_minutes') ? '~'.round($services->avg('response_minutes')).' min' : '—' }}</div>
              <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Avg. Response</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- 1 & 6. Visual Service Categories Grid -->
  <div class="flex items-end justify-between gap-4 mb-5">
    <div>
      <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">Browse by Category</h2>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Select a category to view providers, ratings, languages, and response times.</p>
    </div>
    <button data-url="{{ route('services') }}"  class="text-sm font-bold text-homely-teal hover:underline flex items-center gap-1 shrink-0">
      View all <i data-lucide="arrow-right" class="w-4 h-4"></i>
    </button>
  </div>

  <div id="home-categories-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
    @forelse($categories as $name=>$items)
          <x-category-card :name="$name" :items="$items" :art="$art" />
        @empty
          <p class="muted">No services here yet. Choose a different district.</p>
        @endforelse
  </div>

  <!-- Featured Top-Rated Providers -->
  <div class="flex items-end justify-between gap-4 mb-5">
    <div>
      <h2 class="text-2xl font-extrabold text-slate-900 dark:text-white">Top-Rated Providers Near You</h2>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Compare local specialists by rating and price.</p>
    </div>
  </div>
  <div id="home-featured-providers" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($services->take(3) as $service)
          <x-service-card :service="$service" :favorite="$favorites->contains($service->id)" :reviews="$counts->get($service->id,0)" />
        @endforeach
  </div>
</section>
@endsection

@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section id="view-services" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fade-in">
  <!-- Top Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div class="flex items-center gap-3">
      <button data-url="{{ route('home') }}" aria-label="Home"  class="w-10 h-10 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-700 dark:text-slate-200 hover:border-homely-teal transition">
        <i data-lucide="arrow-left" class="w-5 h-5"></i>
      </button>
      <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">Services</h1>
        <p id="services-dir-subtitle" class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">Browse verified providers across Istanbul</p>
      </div>
    </div>

    <!-- Search + Sort -->
    <div class="flex flex-wrap items-center gap-2.5">
      <div class="relative flex-1 sm:w-64">
        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
        <input id="dir-search-input" type="text" value="{{ $search }}" aria-label="Search services" placeholder="Search provider or service..."
          class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs sm:text-sm focus:outline-none focus:border-homely-teal" />
      </div>
      <select id="dir-sort-select" aria-label="Sort services" class="px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs sm:text-sm font-semibold focus:outline-none focus:border-homely-teal">
        <option value="rating">Sort: Top Rated</option>
        <option value="response">Sort: Fastest Response</option>
        <option value="price">Sort: Lowest Price</option>
      </select>
    </div>
  </div>

  <!-- Multi-Select Removable Category Filter Chips -->
  <div id="dir-category-chips" class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-3 mb-5">
    @foreach($categories as $name=>$items)
          <label class="chip shrink-0 btn rounded-full cursor-pointer">
             <input type="checkbox" class="size-3" value="{{ $name }}" @checked($name === $category)> {{ $name }}
          </label>
        @endforeach
  </div>

  <!-- Active District Notice -->
  <div id="dir-district-banner" class="{{ $district ? '' : 'hidden' }} mb-5 rounded-2xl bg-homely-tealSoft dark:bg-teal-950/50 border border-teal-200 dark:border-teal-800 px-4 py-2.5 flex items-center justify-between text-xs font-semibold text-teal-900 dark:text-teal-200">
    <span id="dir-district-text">{{ $district }}, Istanbul</span>
    <button data-url="{{ route('services',['district'=>'']) }}"  class="underline font-bold text-homely-teal">Show All Istanbul</button>
  </div>

  <!-- Providers Card Grid (3-col desktop, 2-col tablet, 1-col mobile) -->
  <div id="dir-providers-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($services as $service)
          <x-service-card :service="$service" :favorite="$favorites->contains($service->id)" :reviews="$counts->get($service->id,0)" />
        @endforeach
        <div id="empty-directory" hidden class="col-span-full panel text-center">
          <p class="mb-3">No services match these filters.</p>
          <a class="primary" href="{{ route('services',['district'=>'']) }}">Reset All Filters</a>
        </div>
  </div>
</section>
@endsection

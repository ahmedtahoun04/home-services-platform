@extends('layouts.app')
@section('title', 'Book a service')
@section('content')
<section id="view-book" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fade-in">
  <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
    <div>
      <button data-url="{{ route('services') }}"  class="inline-flex items-center gap-1.5 text-sm font-semibold text-homely-teal hover:underline mb-2">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Services
      </button>
      <h1 id="book-header-title" class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">Book {{ $service->name }}</h1>
      <div class="flex flex-wrap items-center gap-3 mt-2 text-sm text-slate-600 dark:text-slate-400">
        <span id="book-header-category" class="px-2.5 py-0.5 rounded-full bg-teal-50 dark:bg-teal-950 text-homely-teal font-semibold text-xs">{{ $service->category }}</span>
        <span class="flex items-center gap-1 font-semibold text-slate-800 dark:text-slate-200">
          <i data-lucide="star" class="w-4 h-4 fill-amber-400 text-amber-400"></i>
          <span id="book-header-rating">{{ $service->rating }}</span>
        </span>
        <span>•</span>
        <span id="book-header-price" class="font-bold text-slate-900 dark:text-white">${{ $service->price }}</span>
        <span>•</span>
        <span id="book-header-provider">{{ $service->providerName() }}</span>
      </div>
    </div>

    <div class="flex items-center gap-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl px-3.5 py-2 shadow-card max-w-full self-start lg:self-center">
      <i data-lucide="wrench" class="w-4 h-4 text-homely-teal"></i>
      <label for="book-service-select" class="text-xs font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">Switch service</label>
      <select id="book-service-select" onchange="location.assign(this.value)" class="min-w-0 text-sm font-semibold text-slate-800 dark:text-slate-100 bg-transparent focus:outline-none cursor-pointer pr-2">
          @foreach($services as $item)
              <option value="{{ route('appointment',$item) }}" @selected($item->is($service))>{{ $item->name }} (${{ $item->price }})</option>
          @endforeach
        </select>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- LEFT: 1. Pick Date & Time -->
    <div class="lg:col-span-6 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-soft p-6">
      <div class="flex items-center justify-between mb-5">
        <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <span class="w-7 h-7 rounded-lg bg-homely-tealSoft dark:bg-teal-950 text-homely-teal text-xs font-extrabold flex items-center justify-center">1</span>
          Pick Date &amp; Time
        </h2>
        <span class="text-xs font-medium text-slate-500">Istanbul (GMT+3)</span>
      </div>

      <!-- Calendar Card -->
      <div class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-[#FFFCF9] dark:bg-slate-800/60 p-4 sm:p-5 mb-6">
        <div class="flex items-center justify-between mb-4">
          <h3 id="calendar-month-label" class="text-lg font-bold text-slate-900 dark:text-white">{{ $first->format('F Y') }}</h3>
          <div class="flex items-center gap-2">
            <button data-month="-1" aria-label="Previous month" class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 text-slate-700 dark:text-slate-200 flex items-center justify-center transition"><i data-lucide="chevron-left" class="w-4 h-4"></i></button>
            <button data-month="1" aria-label="Next month" class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 text-slate-700 dark:text-slate-200 flex items-center justify-center transition"><i data-lucide="chevron-right" class="w-4 h-4"></i></button>
          </div>
        </div>
        <div class="grid grid-cols-7 text-center text-xs font-bold text-slate-500 dark:text-slate-400 mb-2">
          <div>M</div><div>T</div><div>W</div><div>T</div><div>F</div><div>S</div><div>S</div>
        </div>
        <div id="calendar-days-grid" class="grid grid-cols-7 gap-1.5 text-center"></div>
        <div class="flex items-center gap-5 mt-4 pt-3 border-t border-slate-200/70 dark:border-slate-700 text-xs text-slate-500 dark:text-slate-400 font-medium">
          <div class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-homely-coral"></span><span>Free</span></div>
          <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-slate-200 dark:bg-slate-600"></span><span>Closed</span></div>
          <div class="flex items-center gap-1.5"><span class="w-3 h-3 rounded border border-slate-700 dark:border-slate-300"></span><span>Today</span></div>
        </div>
      </div>

      <div>
        <h3 id="selected-date-heading" class="text-sm font-bold text-slate-900 dark:text-white mb-3">Select Preferred Time</h3>
        <div id="time-slots-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
              @foreach(config('homely.slots') as $slot)
                  <button type="button" data-slot="{{ $slot }}" class="btn disabled:opacity-30 aria-pressed:bg-homely-coral aria-pressed:text-white">{{ $slot }}</button>
              @endforeach
            </div>
      </div>
    </div>

    <!-- RIGHT: 2. Your Details -->
    <div class="lg:col-span-6 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-soft p-6">
      <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-5">
        <span class="w-7 h-7 rounded-lg bg-homely-tealSoft dark:bg-teal-950 text-homely-teal text-xs font-extrabold flex items-center justify-center">2</span>
        Your Details
      </h2>

      <div class="rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 p-4 mb-5 space-y-2 text-sm">
        <div class="flex justify-between gap-4"><span class="text-slate-500 dark:text-slate-400">Service</span><span id="summary-service" class="font-bold text-right">{{ $service->name }}</span></div>
        <div class="flex justify-between gap-4"><span class="text-slate-500 dark:text-slate-400">When</span><span id="summary-when" class="font-bold text-right"></span></div>
        <div class="flex justify-between gap-4"><span class="text-slate-500 dark:text-slate-400">Provider</span><span id="summary-provider" class="font-semibold text-right">{{ $service->providerName() }}</span></div>
        <div class="flex justify-between gap-4 pt-2 border-t border-slate-200 dark:border-slate-700"><span class="font-semibold">Total Fixed Price</span><span id="summary-price" class="text-lg font-extrabold text-homely-teal">${{ $service->price }}</span></div>
      </div>

      <form id="booking-form" method="POST" action="{{ route('bookings.store') }}" class="space-y-4" data-reserved="{{ json_encode($reserved) }}" data-today="{{ $today->toDateString() }}" data-time="{{ $today->format('H:i') }}">
            @csrf
            @if($providers->isNotEmpty())
                <label class="block text-sm font-semibold">Your provider
                    <select name="provider_id" id="appointment-provider" class="field mt-1" required>
                        @foreach($providers as $provider)
                            <option value="{{ $provider->user_id }}" @selected($provider->user_id == old('provider_id', request()->integer('provider_id')))>{{ $provider->user->name }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
            <input type="hidden" name="service_id" value="{{ $service->id }}">
            <input type="hidden" name="booking_date" value="{{ old('booking_date',$first->toDateString()) }}">
            <input type="hidden" name="booking_time" value="{{ old('booking_time',config('homely.slots')[0]) }}">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="input-name" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Full Name *</label>
            <input id="input-name" name="contact_name" value="{{ old('contact_name',auth()->user()->name) }}" type="text" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal" />
          </div>
          <div>
            <label for="input-phone" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Phone Number *</label>
            <input id="input-phone" name="phone" value="{{ old('phone',auth()->user()->profile['phone'] ?? '') }}" type="tel" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal" />
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="input-email" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Email Address *</label>
            <input id="input-email" name="email" value="{{ old('email',auth()->user()->email) }}" type="email" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal" />
          </div>
          <div>
            <label for="input-district" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Istanbul District *</label>
            <select id="input-district" name="district" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal">
                @foreach($districts as $area)
                    <option @selected($area === old('district',session('district') ?? auth()->user()->profile['district'] ?? null))>{{ $area }}</option>
                @endforeach
            </select>
          </div>
        </div>
        <div>
          <label for="input-address" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Full Street Address *</label>
          <input id="input-address" name="address" value="{{ old('address',auth()->user()->profile['address'] ?? '') }}" type="text" required placeholder="Neighborhood, Street, Building & Apt No" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal" />
        </div>
        <div>
          <label for="input-notes" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Special Instructions / Notes</label>
          <textarea id="input-notes" name="notes" rows="2" placeholder="Describe the issue or entry instructions..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal resize-none">{{ old('notes') }}</textarea>
        </div>
        <button type="submit" class="w-full py-3.5 rounded-2xl bg-homely-teal hover:bg-homely-tealHover text-white font-bold text-sm shadow-sm transition flex items-center justify-center gap-2">
          <i data-lucide="check-circle-2" class="w-4 h-4"></i>
          Confirm Booking
        </button>
      </form>
    </div>
  </div>
</section>
@endsection

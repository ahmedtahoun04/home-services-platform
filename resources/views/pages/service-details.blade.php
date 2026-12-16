@extends('layouts.app')
@section('title', 'Service details')
@section('content')
<section id="view-provider-detail" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fade-in">
  <button data-url="{{ route('services') }}"  class="inline-flex items-center gap-1.5 text-sm font-bold text-homely-teal hover:underline mb-5">
    <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Services Directory
  </button>

  <div id="provider-detail-content">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
  <!-- Left: Profile Info + Reviews -->
  <div class="lg:col-span-8 space-y-6">
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-soft overflow-hidden">
      <div class="h-56 bg-slate-200 dark:bg-slate-800 relative">
        <img src="{{ $service->cover() }}" alt="" onerror="this.hidden=true" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-linear-to-t from-slate-900/70 to-transparent"></div>
        <div class="absolute bottom-4 left-5 flex items-center gap-3.5 text-white">
          @if($service->avatar)
            <img src="{{ $service->imageUrl($service->avatar) }}" alt="" onerror="this.hidden=true" class="w-16 h-16 rounded-2xl object-cover border-2 border-white shadow-md" />
          @endif
          <div>
            <div class="flex items-center gap-2">
              <h1 class="text-xl sm:text-2xl font-extrabold">{{ $service->providerName() }}</h1>
              <i data-lucide="badge-check" class="w-5 h-5 text-teal-400"></i>
            </div>
            <p class="text-xs sm:text-sm text-slate-200">{{ $service->name }} • {{ $service->category }}</p>
          </div>
        </div>
      </div>

      <div class="p-6 space-y-5">
        <!-- Key Stats Row -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800 text-center">
            <div class="text-base font-extrabold text-amber-500">{{ $service->rating }} ★</div>
            <div class="text-[11px] text-slate-500">{{ $reviews->total() }} Reviews</div>
          </div>
          <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800 text-center">
            <div class="text-base font-extrabold text-homely-teal">{{ $service->response_minutes ? '~'.$service->response_minutes.' min' : '—' }}</div>
            <div class="text-[11px] text-slate-500">Avg. Response</div>
          </div>
          <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800 text-center">
            <div class="text-base font-extrabold">{{ $service->experience ?? '—' }} Years</div>
            <div class="text-[11px] text-slate-500">Experience</div>
          </div>
          <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800 text-center">
            <div class="text-base font-extrabold">{{ implode(', ', $service->languages ?? []) ?: '—' }}</div>
            <div class="text-[11px] text-slate-500">Languages</div>
          </div>
        </div>

        <div>
          <h3 class="text-sm font-bold mb-1.5">About This Service</h3>
          <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $service->description }}</p>
        </div>

        <div>
          <h3 class="text-sm font-bold mb-1.5">Istanbul Areas Covered</h3>
          <div class="flex flex-wrap gap-1.5">
            @foreach($service->areas ?: ['All Istanbul'] as $area)
                      <span class="px-2.5 py-1 rounded-full active text-xs font-bold">{{ $area }}</span>
                    @endforeach
          </div>
        </div>
      </div>
    </div>

    <!-- 4. Public Reviews & Comments Section (with Like & Threaded Reply) -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-card p-6 space-y-5">
      <div class="flex items-center justify-between">
        <h2 class="text-lg font-extrabold">Public Reviews &amp; Comments ({{ $reviews->total() }})</h2>
      </div>
            @include('components.reviews')
          </div>
        </div>
<!-- Right Sticky Booking Action Card -->
<div class="lg:col-span-4 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-soft p-6 max-lg:order-first lg:sticky top-24 space-y-4">
  <div class="flex items-baseline justify-between">
    <span class="text-xs font-bold uppercase text-slate-400">Upfront Fixed Price</span>
    <span class="text-3xl font-extrabold text-homely-teal">${{ $service->price }}</span>
  </div>
            <form action="{{ route('appointment',$service) }}">
                @if(request()->integer('provider_id'))
                    <input type="hidden" name="provider_id" value="{{ request()->integer('provider_id') }}">
                @endif
                <input type="hidden" name="service_id" value="{{ $service->id }}">
                <button class="primary w-full py-3.5 text-sm"><i data-lucide="calendar-plus" class="size-4"></i> Book Appointment</button>
            </form>
            <a class="btn w-full py-3" href="{{ route('messages',$service) }}"><i data-lucide="message-square" class="size-4"></i> Message {{ $service->provider_id ? 'Provider' : 'Homely' }}</a>
          </div>
        </div>
      </div>
    </section>
@endsection

@extends('layouts.app')
@section('title', 'My bookings')
@section('content')
<section id="view-bookings" class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fade-in">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">My Bookings</h1>
      <p class="text-sm text-slate-500 dark:text-slate-400">Track visits and download booking records.</p>
    </div>
    <div class="flex flex-wrap items-center gap-3">
      <div class="inline-flex bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl p-1 shadow-card">
            @foreach(['all'=>'All','upcoming'=>'Upcoming','past'=>'Completed','cancelled'=>'Cancelled'] as $key=>$label)
                <a class="px-2 py-2 rounded-lg text-xs font-bold {{ $tab === $key ? 'bg-slate-900 dark:bg-homely-teal text-white' : 'text-slate-500' }}" href="{{ route('bookings.view',['tab'=>$key]) }}">{{ $label }}</a>
            @endforeach
    </div>
    <button data-url="{{ route('services') }}"  class="px-4 py-2 rounded-xl bg-homely-teal hover:bg-homely-tealHover text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5">
      <i data-lucide="plus" class="w-4 h-4"></i> New Booking
    </button>
  </div>
</div>

<!-- Free 24h Cancellation Notice -->
<div id="bookings-info-banner" class="mb-5 rounded-2xl bg-homely-coralSoft dark:bg-orange-950/30 border border-orange-200/70 dark:border-orange-900/50 px-4 py-3.5 flex items-center gap-3 text-sm text-slate-700 dark:text-slate-200">
  <i data-lucide="calendar-clock" class="w-5 h-5 text-homely-coral shrink-0"></i>
  <span>Cancel for free up to <strong>24 hours before</strong> your scheduled appointment. Every booking includes a printable record.</span>
</div>

<div id="my-bookings-list" class="space-y-4">
        @forelse($bookings as $booking)
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-start sm:items-center gap-4">
      <div class="date-badge-corner w-16 h-16 rounded-2xl bg-[#F8F3EE] dark:bg-slate-800 border border-orange-100 dark:border-slate-700 flex flex-col items-center justify-center shrink-0">
        <span class="text-xl font-extrabold leading-none">{{ $booking->booking_date->format('j') }}</span>
        <span class="text-xs font-bold text-slate-500 mt-0.5">{{ $booking->booking_date->format('M') }}</span>
      </div>
      <div>
        <div class="flex flex-wrap items-center gap-2">
          <span class="text-xs font-bold text-slate-400">BK-{{ $booking->id }}</span>
          <h3 class="text-base font-bold">{{ $booking->snapshot['service'] ?? $booking->service->name }}</h3>
          <x-status :status="$booking->status" />
        </div>
        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">
          {{ $booking->booking_date->format('D') }} • {{ $booking->booking_time }} • {{ $booking->snapshot['provider'] ?? $booking->service->providerName() }} • {{ $booking->snapshot['district'] ?? 'Istanbul' }} • <strong class="text-homely-teal">${{ $booking->snapshot['price'] ?? $booking->service->price }}</strong>
        </div>
      </div>
    </div>
            <div class="flex flex-wrap items-center gap-2">
                <a class="btn" href="{{ route('bookings.record',$booking) }}"><i data-lucide="file-text" class="size-4"></i> View Full Record</a>
                @if($booking->service->is_active)
                    <a class="btn active" href="{{ route('messages',$booking->service_id) }}">Chat</a>
                @endif
                @if($booking->canCancel())
                    <form method="POST" action="{{ route('bookings.cancel',$booking) }}" data-confirm="Cancel this appointment?">
                        @csrf
                        @method('PATCH')
                        <button class="btn text-rose-600">Cancel</button>
                    </form>
                @endif
            </div>
          </div>
        @empty
          <p class="panel muted text-center">No bookings in this view.</p>
        @endforelse
        {{ $bookings->links() }}
      </div>
    </section>
@endsection

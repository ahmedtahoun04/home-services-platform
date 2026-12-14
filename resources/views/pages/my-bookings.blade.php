@extends('layouts.app')

@section('title', 'My Bookings - Homely')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fade-in">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">My Bookings</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Track upcoming visits, past history, and your booking records.</p>
        </div>
        <a href="{{ route('messages.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold transition inline-flex items-center gap-2"><i data-lucide="message-circle" class="w-4 h-4"></i> Messages</a>
        <a href="{{ route('home') }}#services" class="px-4 py-2 rounded-xl bg-homely-teal hover:bg-homely-tealHover text-white text-xs font-bold shadow-sm transition inline-flex items-center gap-2"><i data-lucide="plus" class="w-4 h-4"></i> New Booking</a>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-2xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-900 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-200" role="status">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-5 rounded-2xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900 px-4 py-3 text-sm text-rose-800 dark:text-rose-200" role="alert">{{ session('error') }}</div>
    @endif

    <div class="inline-flex bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl p-1 shadow-card mb-5">
        <button type="button" data-booking-tab="upcoming" class="booking-tab px-3.5 py-1.5 rounded-lg text-xs font-bold transition">Upcoming</button>
        <button type="button" data-booking-tab="past" class="booking-tab px-3.5 py-1.5 rounded-lg text-xs font-bold transition">Past</button>
        <button type="button" data-booking-tab="cancelled" class="booking-tab px-3.5 py-1.5 rounded-lg text-xs font-bold transition">Cancelled</button>
    </div>

    <div id="bookings-info-banner" class="mb-5 rounded-2xl bg-homely-coralSoft dark:bg-orange-950/30 border border-orange-200/70 dark:border-orange-900/50 px-4 py-3.5 flex items-center gap-3 text-sm text-slate-700 dark:text-slate-200">
        <i data-lucide="calendar-clock" class="w-5 h-5 text-homely-coral shrink-0"></i>
        <span>Change or cancel for free up to <strong>24 hours before</strong> your scheduled appointment. Keep your booking details for reference.</span>
    </div>

    <div id="my-bookings-list" class="space-y-4">
    @forelse($bookings as $booking)
        @php
            $status = $booking->status;
            $tab = $status === 'Completed' ? 'past' : ($status === 'Cancelled' ? 'cancelled' : 'upcoming');
            $statusClass = match($status) {
                'Pending' => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-200',
                'Approved' => 'bg-sky-100 text-sky-800 dark:bg-sky-950 dark:text-sky-200',
                'Completed' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200',
                'Cancelled' => 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-200',
                default => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200',
            };
        @endphp
        <article data-booking-card data-status-tab="{{ $tab }}" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-4 min-w-0">
                <div class="date-badge-corner w-16 h-16 rounded-2xl bg-[#F8F3EE] dark:bg-slate-800 border border-orange-100 dark:border-slate-700 flex flex-col items-center justify-center shrink-0">
                    <span class="text-xl font-extrabold leading-none text-slate-900 dark:text-white">{{ $booking->booking_date->format('d') }}</span>
                    <span class="text-xs font-bold text-slate-500 mt-0.5">{{ $booking->booking_date->format('M') }}</span>
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold text-slate-400">#{{ $booking->id }}</span>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">{{ $booking->service->name }}</h2>
                        <span class="{{ $statusClass }} text-[11px] px-2.5 py-1 rounded-full font-bold">{{ $status }}</span>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $booking->booking_date->format('D') }} · {{ $booking->booking_time }} · {{ $booking->service->category }}</p>
                    @if($booking->address)<p class="text-xs text-slate-500 dark:text-slate-400 mt-1"><i data-lucide="map-pin" class="w-3 h-3 inline"></i> {{ $booking->address }}</p>@endif
                    @if($booking->notes)<p class="text-xs text-slate-400 mt-1">Note: {{ $booking->notes }}</p>@endif
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                <div class="mr-2"><span class="text-[10px] text-slate-400 block">Fixed price</span><strong class="text-lg text-slate-900 dark:text-white">${{ number_format((float)$booking->service->price,2) }}</strong></div>
                <a href="{{ route('service.details',['id'=>$booking->service_id]) }}" class="px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-homely-teal text-xs font-bold text-slate-700 dark:text-slate-200">Book Again</a>
                @if($booking->canBeCancelledByCustomer())
                    <form action="{{ route('bookings.cancel',$booking) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                        @csrf @method('PATCH')
                        <button type="submit" class="px-3 py-2 rounded-xl bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-300 text-xs font-bold">Cancel</button>
                    </form>
                @endif
            </div>
        </article>
    @empty
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center text-sm text-slate-500">No bookings yet. Your appointments will appear here.</div>
    @endforelse
    </div>
    <div id="empty-filter-state" class="hidden bg-white dark:bg-slate-900 rounded-3xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center text-sm text-slate-500">No bookings in this category.</div>
    @if($bookings->hasPages())<div class="mt-6">{{ $bookings->links() }}</div>@endif
</section>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',function(){
 const buttons=document.querySelectorAll('[data-booking-tab]'),cards=[...document.querySelectorAll('[data-booking-card]')],empty=document.getElementById('empty-filter-state'),banner=document.getElementById('bookings-info-banner');
 function show(tab){
  let visible=0;
  cards.forEach(card=>{const match=card.dataset.statusTab===tab;card.classList.toggle('hidden',!match);if(match)visible++;});
  empty.classList.toggle('hidden',visible!==0);
  banner.classList.toggle('hidden',tab!=='upcoming');
  buttons.forEach(btn=>{const active=btn.dataset.bookingTab===tab;btn.className='booking-tab px-3.5 py-1.5 rounded-lg text-xs font-bold transition '+(active?'bg-slate-900 dark:bg-homely-teal text-white':'text-slate-500 hover:text-slate-900 dark:hover:text-white');});
 }
 buttons.forEach(btn=>btn.addEventListener('click',()=>show(btn.dataset.bookingTab)));
 show('upcoming');
});
</script>
@endpush
@endsection

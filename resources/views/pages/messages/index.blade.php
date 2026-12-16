@extends('layouts.app')

@section('title', 'Messages - Homely')

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-7">
        <p class="text-xs font-bold uppercase tracking-widest text-homely-teal">Homely inbox</p>
        <h1 class="text-3xl font-extrabold mt-2">Messages</h1>
        <p class="text-sm text-slate-500 mt-2">Conversations connected to your bookings. New messages appear at the top.</p>
    </div>

    <x-inbox-tabs />
    <div class="space-y-3">
        @forelse($bookings as $booking)
            @php($isCustomer = (int) $booking->user_id === (int) auth()->id())
            <a href="{{ route('messages.show', $booking) }}" class="block bg-white dark:bg-slate-900 border {{ $booking->unread_messages_count ? 'border-homely-teal ring-1 ring-homely-teal/20' : 'border-slate-200 dark:border-slate-800' }} rounded-2xl p-5 hover:border-homely-teal transition">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-bold truncate">{{ $booking->service->name }}</h2>
                            @if($booking->unread_messages_count)
                                <span class="rounded-full bg-homely-teal text-white px-2.5 py-1 text-[10px] font-bold">{{ $booking->unread_messages_count }} new</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Booking #{{ $booking->id }} · {{ $booking->booking_date->format('M d, Y') }} · {{ $isCustomer ? 'Customer' : 'Provider' }} conversation</p>
                    </div>
                    <span class="shrink-0 text-xs font-bold text-homely-teal">Open chat →</span>
                </div>
                <div class="flex items-center justify-between gap-3 mt-3">
                    <p class="text-xs text-slate-500">{{ $booking->messages_count }} messages</p>
                    @if($booking->messages_max_created_at)
                        <time class="text-[11px] text-slate-400" datetime="{{ $booking->messages_max_created_at }}">{{ \Illuminate\Support\Carbon::parse($booking->messages_max_created_at)->diffForHumans() }}</time>
                    @else
                        <span class="text-[11px] text-slate-400">No messages yet</span>
                    @endif
                </div>
            </a>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center">
                <h2 class="font-bold">No conversations yet</h2>
                <p class="text-sm text-slate-500 mt-2">Messages will appear here when a booking is available to discuss.</p>
            </div>
        @endforelse
    </div>
    @if($bookings->hasPages())<div class="mt-6">{{ $bookings->links() }}</div>@endif
</section>
@endsection

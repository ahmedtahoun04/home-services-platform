@extends('layouts.app')

@section('title', 'My Bookings - Homely')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">My Bookings</h1>
        <p class="text-slate-500 text-sm">Manage and track your service appointments.</p>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('success') }}</div>
    @endif

    <div class="space-y-4">
        @forelse ($bookings as $booking)
            @php
                $statusClasses = match ($booking->status) {
                    'Pending' => 'bg-amber-100 text-amber-800',
                    'Approved' => 'bg-sky-100 text-sky-800',
                    'Completed' => 'bg-emerald-100 text-emerald-800',
                    default => 'bg-slate-100 text-slate-700',
                };
            @endphp
            <article class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-teal-50 text-tealPrimary rounded-xl flex items-center justify-center shrink-0 font-bold" aria-hidden="true">⌂</div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-bold text-slate-900 text-base">{{ $booking->service->name }}</h2>
                            <span class="{{ $statusClasses }} text-xs px-2.5 py-0.5 rounded-full font-medium">{{ $booking->status }}</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">{{ $booking->service->category }} · {{ $booking->booking_date->format('M d, Y') }} · {{ $booking->booking_time }}</p>
                        @if ($booking->address)
                            <p class="text-xs text-slate-600 mt-1">Address: {{ $booking->address }}</p>
                        @endif
                        @if ($booking->notes)
                            <p class="text-xs text-slate-500 mt-1">Note: {{ $booking->notes }}</p>
                        @endif
                        <p class="text-xs text-slate-400 mt-2">Booking #{{ $booking->id }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-between md:justify-end border-t md:border-t-0 border-slate-100 pt-4 md:pt-0">
                    <div class="md:text-right">
                        <span class="text-xs text-slate-400 block">Service Price</span>
                        <span class="text-lg font-extrabold text-slate-900">${{ number_format((float) $booking->service->price, 2) }}</span>
                    </div>
                    <a href="{{ route('service.details', ['id' => $booking->service_id]) }}" class="ml-5 text-xs text-tealPrimary hover:underline font-semibold">Book Again</a>
                </div>
            </article>
        @empty
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center">
                <h2 class="font-bold text-slate-800 mb-2">No bookings yet</h2>
                <p class="text-sm text-slate-500 mb-5">When you book a home service, it will appear here.</p>
                <a href="{{ route('home') }}#services" class="inline-flex bg-tealPrimary hover:bg-tealHover text-white px-5 py-2.5 rounded-lg text-sm font-semibold">Explore services</a>
            </div>
        @endforelse
    </div>

    @if ($bookings->hasPages())
        <div class="mt-6">{{ $bookings->links() }}</div>
    @endif
</div>
@endsection

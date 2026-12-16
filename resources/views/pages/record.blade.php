@extends('layouts.app')
@section('title', 'Booking record')
@section('content')

@php($record = $booking->snapshot)
<div class="max-w-3xl my-8 mx-auto p-4 space-y-5">
    <div class="flex justify-between items-center gap-4">
        <h1 class="font-extrabold text-2xl">Booking record BK-{{ $booking->id }}</h1>
        <button class="primary" onclick="window.print()">Print / Save PDF</button>
    </div>
    <div class="panel space-y-3">
        <x-status :status="$booking->status" />
        <h2 class="font-bold text-xl">{{ $record['service'] ?? $booking->service->name }}</h2>
        <p>{{ $booking->booking_date->format('l, j F Y') }} · {{ $booking->booking_time }} (Istanbul)</p>
        <p>{{ $record['provider'] ?? $booking->service->providerName() }} · ${{ $record['price'] ?? $booking->service->price }}</p>
        @unless($record)
            <p class="muted">This older booking uses the current listing and account details.</p>
        @endunless
        <h2 class="font-bold pt-3">Customer</h2>
        <p>{{ $record['name'] ?? $booking->user->name }} · {{ $record['email'] ?? $booking->user->email }} {{ $record['phone'] ?? '' }}</p>
        <p>{{ $booking->address }} {{ $record['district'] ?? '' }}</p>
        <p class="muted">{{ $booking->notes }}</p>
    </div>
    <section class="panel space-y-3 text-sm">
        <h2 class="font-bold">Booking history · Istanbul time</h2>
        @forelse($booking->history ?? [] as $event)
            <p>{{ $event['time'] }} · {{ $event['actor'] }} · {{ $event['action'] }}</p>
        @empty
            <p>Created {{ $booking->created_at?->timezone('Europe/Istanbul') }}</p>
        @endforelse
    </section>
    @if(auth()->user()->isAdmin())
        <form method="POST" action="{{ route('admin.notes',$booking) }}" class="panel space-y-3">
            @csrf
            @method('PATCH')
            <label class="font-bold">Internal notes
                <textarea name="case_notes" maxlength="2000" class="field mt-3">{{ $booking->case_notes }}</textarea>
            </label>
            <button class="primary">Save Notes</button>
        </form>
        <a class="btn no-print" href="{{ route('admin.dashboard') }}">Back to dashboard</a>
    @else
        <a class="btn no-print" href="{{ route('bookings.view') }}">Back to bookings</a>
    @endif
</div>

@endsection

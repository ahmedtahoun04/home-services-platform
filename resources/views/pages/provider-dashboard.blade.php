@extends('layouts.app')

@section('title', 'Provider Dashboard - Homely')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-homely-teal">Homely professionals</p>
            <h1 class="text-3xl font-extrabold mt-2">Provider Dashboard</h1>
            <p class="text-sm text-slate-500 mt-2">Welcome, {{ $application->user->name }}. Manage bookings for your assigned services.</p>
        </div>
        <span class="inline-flex w-fit rounded-full bg-emerald-50 text-emerald-700 px-3 py-1.5 text-xs font-bold">Approved provider</span>
    </div>

    @if(session('success'))
        <div role="status" aria-live="polite" class="mb-5 rounded-xl bg-emerald-50 text-emerald-800 px-4 py-3 text-sm">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div role="alert" aria-live="assertive" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 text-rose-800 px-4 py-3 text-sm">
            <p class="font-bold">The booking could not be updated.</p>
            <ul class="mt-2 list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5"><p class="text-sm text-slate-500">Pending bookings</p><p class="text-3xl font-extrabold mt-2">{{ $counts['pending'] }}</p></div>
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5"><p class="text-sm text-slate-500">Approved bookings</p><p class="text-3xl font-extrabold mt-2">{{ $counts['approved'] }}</p></div>
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5"><p class="text-sm text-slate-500">Completed bookings</p><p class="text-3xl font-extrabold mt-2">{{ $counts['completed'] }}</p></div>
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5"><p class="text-sm text-slate-500">Cancelled bookings</p><p class="text-3xl font-extrabold mt-2">{{ $counts['cancelled'] }}</p></div>
    </div>

    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 overflow-hidden">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800">
            <h2 class="font-bold text-lg">Bookings for your services</h2>
            <p class="text-sm text-slate-500 mt-1">You can only view and update bookings linked to services assigned to your provider profile.</p>
            <nav class="flex flex-wrap gap-2 mt-4" aria-label="Filter bookings by status">
                @php($filters = ['All' => null, 'Pending' => \App\Models\Booking::STATUS_PENDING, 'Approved' => \App\Models\Booking::STATUS_APPROVED, 'Completed' => \App\Models\Booking::STATUS_COMPLETED, 'Cancelled' => \App\Models\Booking::STATUS_CANCELLED])
                @foreach($filters as $label => $value)
                    <a href="{{ route('provider.dashboard', $value ? ['status' => $value] : []) }}"
                       @class(['rounded-full px-3 py-1.5 text-xs font-bold border transition', 'bg-homely-teal text-white border-homely-teal' => $statusFilter === $value, 'border-slate-200 dark:border-slate-700 hover:border-homely-teal' => $statusFilter !== $value])>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($bookings as $booking)
                <div class="p-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="min-w-0">
                        <h3 class="font-bold">{{ $booking->service->name }} <span class="text-xs font-normal text-slate-500">· Booking #{{ $booking->id }}</span></h3>
                        <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">Customer: {{ $booking->user->name }}</p>
                        <p class="text-xs text-slate-500 mt-1">{{ $booking->booking_date->format('M d, Y') }} · {{ $booking->booking_time }}</p>
                        @if($booking->address)<p class="text-xs text-slate-500 mt-1">{{ $booking->address }}</p>@endif
                        @if($booking->notes)<p class="text-sm text-slate-500 mt-2">{{ $booking->notes }}</p>@endif
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span @class(['rounded-full px-3 py-1 text-xs font-bold', 'bg-slate-100 text-slate-700' => $booking->status === \App\Models\Booking::STATUS_COMPLETED, 'bg-emerald-50 text-emerald-700' => $booking->status === \App\Models\Booking::STATUS_APPROVED, 'bg-rose-50 text-rose-700' => $booking->status === \App\Models\Booking::STATUS_CANCELLED, 'bg-amber-50 text-amber-700' => $booking->status === \App\Models\Booking::STATUS_PENDING])>{{ $booking->status }}</span>
                        <a href="{{ route('messages.show', $booking) }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 dark:border-slate-700 px-3 py-2 text-xs font-bold hover:border-homely-teal">
                            Message customer
                            @if($booking->unread_messages_count > 0)
                                <span class="inline-flex min-w-5 h-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] text-white">{{ $booking->unread_messages_count > 99 ? '99+' : $booking->unread_messages_count }}</span>
                            @endif
                        </a>
                        @if($booking->canMoveTo(\App\Models\Booking::STATUS_APPROVED))
                            <form method="POST" action="{{ route('provider.bookings.status', $booking) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ \App\Models\Booking::STATUS_APPROVED }}"><button class="rounded-xl bg-homely-teal px-3 py-2 text-xs font-bold text-white">Approve</button></form>
                        @elseif($booking->canMoveTo(\App\Models\Booking::STATUS_COMPLETED))
                            <form method="POST" action="{{ route('provider.bookings.status', $booking) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ \App\Models\Booking::STATUS_COMPLETED }}"><button class="rounded-xl bg-homely-teal px-3 py-2 text-xs font-bold text-white">Mark completed</button></form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-10 text-center"><h3 class="font-bold">No bookings yet</h3><p class="text-sm text-slate-500 mt-2">Bookings for your assigned services will appear here.</p></div>
            @endforelse
        </div>
        @if($bookings->hasPages())<div class="p-5">{{ $bookings->links() }}</div>@endif
    </div>
</section>
@endsection

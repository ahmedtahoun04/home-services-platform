@extends('layouts.app')

@section('title', 'Notifications - Homely')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-7">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-homely-teal">Your updates</p>
            <h1 class="text-3xl font-extrabold mt-2">Notifications</h1>
            <p class="text-sm text-slate-500 mt-2">Booking updates and new messages in one place.</p>
        </div>
        @if(auth()->user()->unreadNotifications()->exists())
            <form method="POST" action="{{ route('notifications.read-all') }}">@csrf
                <button class="text-sm font-bold text-homely-teal hover:underline">Mark all as read</button>
            </form>
        @endif
    </div>
    @if(session('success'))<div class="mb-4 rounded-xl bg-emerald-50 text-emerald-800 px-4 py-3 text-sm">{{ session('success') }}</div>@endif
    <div class="space-y-3">
        @forelse($notifications as $notification)
            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                @csrf
                <button type="submit" class="w-full text-left rounded-2xl border {{ $notification->read_at ? 'border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900' : 'border-homely-teal/50 bg-teal-50/70 dark:bg-teal-950/20' }} p-5 hover:border-homely-teal transition">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="font-bold">{{ $notification->data['title'] ?? 'Homely update' }}</h2>
                            <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">{{ $notification->data['message'] ?? '' }}</p>
                            <time class="text-xs text-slate-400 mt-3 block">{{ $notification->created_at->diffForHumans() }}</time>
                        </div>
                        @unless($notification->read_at)<span class="w-2.5 h-2.5 rounded-full bg-homely-teal mt-1 shrink-0"></span>@endunless
                    </div>
                </button>
            </form>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center">
                <h2 class="font-bold">You're all caught up</h2>
                <p class="text-sm text-slate-500 mt-2">New booking and message updates will appear here.</p>
            </div>
        @endforelse
    </div>
    @if($notifications->hasPages())<div class="mt-6">{{ $notifications->links() }}</div>@endif
</section>
@endsection

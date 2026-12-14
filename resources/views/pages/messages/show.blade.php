@extends('layouts.app')

@section('title', 'Booking #'.$booking->id.' Messages - Homely')

@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <a href="{{ route('messages.index') }}" class="text-sm font-bold text-homely-teal hover:underline">← Back to messages</a>
    <div class="mt-5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl overflow-hidden">
        <div class="p-5 border-b border-slate-200 dark:border-slate-800">
            <p class="text-xs text-slate-500">Booking #{{ $booking->id }} · {{ $booking->status }}</p>
            <h1 class="text-xl font-extrabold mt-1">{{ $booking->service->name }}</h1>
            <p class="text-xs text-slate-500 mt-1">{{ $booking->booking_date->format('D, M d, Y') }} · {{ $booking->booking_time }}</p>
            <p class="text-sm mt-3"><span class="text-slate-500">{{ $isProvider ? 'Customer' : 'Assigned provider' }}:</span> <span class="font-semibold">{{ $conversationPartner ?: 'No provider assigned yet' }}</span></p>
        </div>

        @if(session('success'))
            <div class="mx-5 mt-4 rounded-xl bg-emerald-50 text-emerald-800 px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mx-5 mt-4 rounded-xl bg-rose-50 text-rose-700 px-4 py-3 text-sm">{{ $errors->first() }}</div>
        @endif

        <div id="message-thread" class="h-[420px] overflow-y-auto p-5 space-y-3 bg-slate-50 dark:bg-slate-950">
            @forelse($messages as $message)
                <div id="{{ $loop->last ? 'latest-message' : '' }}" class="flex {{ (int) $message->sender_id === (int) auth()->id() ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[85%] sm:max-w-[70%] rounded-2xl px-4 py-3 {{ (int) $message->sender_id === (int) auth()->id() ? 'bg-homely-teal text-white rounded-br-md' : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-bl-md' }}">
                        <p class="text-[11px] font-bold opacity-75 mb-1">{{ $message->sender->name }}</p>
                        <p class="text-sm whitespace-pre-line break-words">{{ $message->body }}</p>
                        <p class="text-[10px] opacity-60 mt-2 text-right">{{ $message->created_at->format('M d, g:i A') }}</p>
                    </div>
                </div>
            @empty
                <div class="h-full flex items-center justify-center text-center text-sm text-slate-500">Start the conversation about this booking.</div>
            @endforelse
        </div>

        <form method="POST" action="{{ route('messages.store', $booking) }}" class="p-4 border-t border-slate-200 dark:border-slate-800 flex gap-3">
            @csrf
            <div class="flex-1">
                <textarea name="body" rows="2" maxlength="3000" required placeholder="Write a message..." class="w-full resize-y rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-4 py-3 text-sm focus:outline-none focus:border-homely-teal">{{ old('body') }}</textarea>
                @error('body')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="self-end px-5 py-3 rounded-xl bg-homely-teal hover:bg-homely-tealHover text-white text-sm font-bold">Send</button>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const thread = document.getElementById('message-thread');
    if (thread) thread.scrollTop = thread.scrollHeight;
});
</script>
@endpush

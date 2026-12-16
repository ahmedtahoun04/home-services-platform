<a href="{{ route('notifications.index') }}" data-inbox="{{ route('inbox.counts') }}" aria-label="Notifications" class="btn relative p-2">
    <i data-lucide="bell" class="size-4"></i>
    <span data-count="notifications" aria-live="polite" @if(!$unread['notifications']) hidden @endif class="absolute -top-2 -right-1 bg-rose-600 text-white rounded-full text-[10px] px-1.5">{{ $unread['notifications'] }}</span>
</a>

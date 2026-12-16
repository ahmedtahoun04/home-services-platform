<nav class="flex gap-2 mb-4" aria-label="Conversation type">
    @foreach(['bookings' => ['messages.index', 'Booking chats'], 'direct' => ['messages', 'Service questions']] as $key => [$name, $label])
        <a class="btn {{ request()->routeIs($name) ? 'active' : '' }}" href="{{ route($name) }}">
            {{ $label }}
            <span data-count="{{ $key }}" @if(!$unread[$key]) hidden @endif class="rounded-full text-xs bg-teal-700 px-2 text-white">{{ $unread[$key] }}</span>
        </a>
    @endforeach
</nav>

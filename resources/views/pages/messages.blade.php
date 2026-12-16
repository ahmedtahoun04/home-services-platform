@extends('layouts.app')
@section('title', 'Messages')
@section('content')
<section id="view-messages" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 animate-fade-in">
  <x-inbox-tabs />
  <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-soft overflow-hidden grid grid-cols-1 lg:grid-cols-12 lg:h-[640px]">
    <!-- Left Pane -->
    <div class="lg:col-span-4 border-r border-slate-200 dark:border-slate-800 flex flex-col max-lg:max-h-56 lg:min-h-0 bg-slate-50/40 dark:bg-slate-900/60">
      <div class="p-4 border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white mb-3">Chats</h2>
<div class="relative">
  <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
  <input id="chat-search-input" type="text" aria-label="Search conversations" placeholder="Search conversations..."
    class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-slate-50 dark:bg-slate-800 focus:outline-none focus:border-homely-teal" />
</div>
      </div>
          <div id="chat-list-container" class="flex-1 overflow-y-auto p-2 space-y-1">
            @forelse($threads as $thread)
              <a href="{{ route('messages',[$thread->service_id,$thread->customer_id]) }}" class="block text-sm font-bold p-3 rounded-xl hover:bg-teal-50 dark:hover:bg-slate-800 {{ $service?->id === $thread->service_id && $customer === $thread->customer_id ? 'active' : '' }}">
                {{ $thread->customer_id === $user->id ? ($thread->provider ?? 'Homely') : $thread->customer }}
                @if($thread->unread)
                    <span class="rounded-full bg-teal-700 text-white text-xs px-2 py-0.5">{{ $thread->unread }} new</span>
                @endif
                <p class="muted">{{ $thread->name }}</p>
              </a>
            @empty
              <p class="muted p-4">Start a chat from a service page.</p>
            @endforelse
          </div>
        </div>
        <div class="lg:col-span-8 min-w-0 flex flex-col min-h-0 max-lg:h-[450px]">
        @if($service)
            <div class="p-4 font-bold border-b border-slate-200 dark:border-slate-800">{{ $service->name }}
                <p class="muted">{{ $service->provider_id ? 'Provider conversation' : 'Messages are handled by the Homely team.' }}</p>
            </div>
            <div id="chat-messages-area" data-last="{{ $messages->last()?->id }}" class="flex-1 overflow-y-auto p-5 space-y-3 bg-slate-50/50 dark:bg-slate-950/40">
                @foreach($messages as $message)
                    <div class="w-fit max-w-4/5 p-3 rounded-xl text-sm {{ $message->sender_id === $user->id ? 'ml-auto bg-teal-700 text-white' : 'bg-slate-100 dark:bg-slate-800' }}">
                        <strong class="text-xs">{{ $message->name }}</strong>
                        <p>{{ $message->body }}</p>
                    </div>
                @endforeach
            </div>
            <form method="POST" action="{{ route('conversations.store',[$service,$customer]) }}" class="flex gap-2 p-4">
                @csrf
                <input class="field min-w-0" name="body" id="chat-message-input" placeholder="Type a message..." required maxlength="2000">
                <button class="primary"><i data-lucide="send" class="size-4"></i> Send</button>
            </form>
        @else
            <div class="m-auto text-center space-y-3">
                <p class="muted">Choose a conversation or find a service.</p>
                <a class="primary" href="{{ route('services') }}">Explore Services</a>
            </div>
        @endif
        </div>
      </div>
    </section>
@endsection

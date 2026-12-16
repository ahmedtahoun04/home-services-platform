@foreach(['home'=>'Home', 'services'=>'Services', 'bookings.view'=>'My Bookings', 'messages'=>'Messages'] as $route=>$label)
  <a href="{{ route($route) }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800 {{ request()->routeIs($route) ? 'active' : '' }}">
      {{ $label }}
      @if($route === 'bookings.view' && $upcoming)
          <span class="rounded-full bg-teal-50 dark:bg-teal-950 px-2 text-xs text-homely-teal">{{ $upcoming }}</span>
      @endif
  </a>
@endforeach
@if(auth()->user()?->isAdmin())
    <a class="btn text-amber-700 dark:text-amber-400" href="{{ route('admin.dashboard') }}"><i data-lucide="shield-check" class="size-4"></i>Admin Panel</a>
@endif

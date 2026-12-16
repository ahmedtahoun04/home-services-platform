@guest
    <a href="{{ route('login') }}" class="btn border-0">Log In</a>
    <a href="{{ route('register') }}" class="primary">Sign Up</a>
@else
    <a class="btn py-1 pl-1 rounded-full" href="{{ route('profile') }}">
        <x-avatar :user="auth()->user()" />
        <span class="truncate max-w-24">{{ Str::before(auth()->user()->name, ' ') }}</span>
    </a>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button title="Sign Out" class="btn p-2" aria-label="Sign Out"><i data-lucide="log-out" class="size-4"></i></button>
    </form>
@endguest

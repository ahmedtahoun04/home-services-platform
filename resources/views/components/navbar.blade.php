<header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                <span class="w-9 h-9 rounded-xl bg-teal-600 text-white flex items-center justify-center font-extrabold text-xl shadow-sm">h</span>
                <span class="font-extrabold text-xl tracking-tight text-slate-900">homely<span class="text-teal-600">.</span></span>
            </a>
            <span class="hidden xl:inline-flex items-center gap-1.5 rounded-full bg-slate-50 border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-600"><span class="text-teal-600">⌖</span> All Istanbul <span class="text-slate-400">⌄</span></span>
        </div>
        <nav class="hidden md:flex items-center gap-1 text-sm font-semibold text-slate-600">
            <a href="{{ route('home') }}" class="px-3 py-2 rounded-xl hover:bg-teal-50 hover:text-teal-700 transition">Home</a>
            <a href="{{ route('home') }}#categories" class="px-3 py-2 rounded-xl hover:bg-teal-50 hover:text-teal-700 transition">Services</a>
            @auth
                <a href="{{ route('bookings.view') }}" class="px-3 py-2 rounded-xl hover:bg-teal-50 hover:text-teal-700 transition">My Bookings</a>
            @endauth
        </nav>
        <div class="flex items-center gap-2">
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex text-xs font-bold text-amber-700 bg-amber-50 px-3 py-2 rounded-lg">Admin</a>
                @endif
                <span class="hidden lg:inline text-sm font-semibold text-slate-700">{{ auth()->user()->name ?? 'Account' }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-xs font-bold text-slate-600 border border-slate-200 px-3 py-2 rounded-lg hover:bg-slate-50">Logout</button></form>
            @else
                <a href="{{ route('login') }}" class="text-xs font-bold text-slate-600 px-3 py-2 hover:text-teal-700">Login</a>
                <a href="{{ route('register') }}" class="text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 px-4 py-2.5 rounded-xl transition">Sign Up</a>
            @endauth
        </div>
    </div>
</header>
<header id="customer-navbar" class="sticky top-0 z-40 bg-white/95 dark:bg-slate-900/95 backdrop-blur border-b border-slate-200 dark:border-slate-800 transition-colors">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
    <!-- Left: Brand + Istanbul Location Selector -->
    <div class="flex items-center gap-3 min-w-0">
      <button aria-label="Homely home" data-url="{{ route('home') }}" class="flex items-center gap-2 group focus:outline-none shrink-0">
        <span class="w-9 h-9 rounded-xl bg-homely-teal text-white flex items-center justify-center shadow-sm group-hover:bg-homely-tealHover transition">
          <i data-lucide="home" class="w-5 h-5 stroke-[2.4]"></i>
        </span>
        <span class="hidden min-[470px]:inline text-xl font-extrabold tracking-tight text-homely-teal">homely<span class="text-slate-900 dark:text-white">.</span></span>
      </button>

      <!-- 7. Istanbul Location / Area Selector Pill -->
      <div class="relative" id="location-dropdown-wrapper">
        <button data-toggle="location-dropdown-menu" aria-expanded="false" class="flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 hover:border-homely-teal text-xs font-bold text-slate-700 dark:text-slate-200 transition max-w-[108px] min-[450px]:max-w-[138px] sm:max-w-[190px]">
          <i data-lucide="map-pin" class="w-3.5 h-3.5 text-homely-teal shrink-0"></i>
          <span id="navbar-location-label" class="truncate">{{ session('district') ?: 'All Istanbul' }}</span>
          <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
        </button>

        <!-- Searchable 39 Istanbul Districts Dropdown -->
        <div id="location-dropdown-menu" class="hidden absolute -left-12 min-[470px]:-left-24 sm:left-0 mt-2 w-72 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-xl p-3 z-50 animate-fade-in">
          <div class="relative mb-2">
            <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input id="district-search-input" type="text" aria-label="Search Istanbul district" placeholder="Search Istanbul district..."
              class="w-full pl-8 pr-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs focus:outline-none focus:border-homely-teal" />
          </div>
          <div id="district-dropdown-list" class="max-h-60 overflow-y-auto space-y-0.5 text-xs">
            @foreach(['All Istanbul', ...config('homely.districts')] as $item)
                <a class="block px-3 py-2 hover:bg-teal-50 dark:hover:bg-slate-800 rounded-lg" href="{{ route(request()->routeIs('services') ? 'services' : 'home', ['district'=>$loop->first ? '' : $item]) }}">{{ $item }}</a>
              @endforeach
          </div>
        </div>
      </div>
    </div>
    <nav class="hidden xl:flex items-center gap-1" id="desktop-nav">
        @include('components.navigation-links')
    </nav>
    <div class="flex items-center gap-2">
@auth
            @include('components.alerts')
        @endauth
<button data-theme="toggle" class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-homely-teal transition" title="Toggle Dark/Light Mode" aria-label="Toggle Dark/Light Mode">
  <i id="theme-icon-sun" data-lucide="sun" class="w-4 h-4 hidden dark:block text-amber-400"></i>
  <i id="theme-icon-moon" data-lucide="moon" class="w-4 h-4 block dark:hidden"></i>
</button>
        <div class="hidden sm:flex gap-2 items-center">
            @include('components.account-links')
        </div>
        <button data-toggle="mobile-menu" aria-expanded="false" class="xl:hidden btn p-2" aria-label="Toggle menu"><i data-lucide="menu" class="size-5"></i></button>
    </div>
  </div>
  <nav id="mobile-menu" class="hidden xl:hidden border-t border-slate-200 dark:border-slate-800 p-3">
      @include('components.navigation-links')
      <div class="flex sm:hidden gap-2 mt-2">
          @include('components.account-links')
      </div>
  </nav>
</header>

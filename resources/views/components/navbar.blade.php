<header id="customer-navbar" class="sticky top-0 z-40 bg-white/95 dark:bg-slate-900/95 backdrop-blur border-b border-slate-200 dark:border-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group focus:outline-none shrink-0">
                <span class="w-9 h-9 rounded-xl bg-homely-teal text-white flex items-center justify-center shadow-sm group-hover:bg-homely-tealHover transition"><i data-lucide="home" class="w-5 h-5 stroke-[2.4]"></i></span>
                <span class="text-xl font-extrabold tracking-tight text-homely-teal">homely<span class="text-slate-900 dark:text-white">.</span></span>
            </a>
            <div class="relative hidden sm:block" id="location-dropdown-wrapper">
                <button type="button" onclick="document.getElementById('location-dropdown-menu').classList.toggle('hidden')" class="flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 hover:border-homely-teal text-xs font-bold text-slate-700 dark:text-slate-200 transition max-w-[190px] sm:max-w-[220px]">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-homely-teal shrink-0"></i><span id="navbar-location-label" class="truncate">All Istanbul</span><i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
                </button>
                <div id="location-dropdown-menu" class="hidden absolute left-0 mt-2 w-72 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-xl p-3 z-50">
                    <input id="district-search-input" type="text" oninput="filterDistrictOptions()" placeholder="Search Istanbul district..." class="w-full px-3 py-2 mb-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs focus:outline-none focus:border-homely-teal">
                    <div id="district-dropdown-list" class="max-h-60 overflow-y-auto space-y-0.5 text-xs">
                        <button type="button" onclick="selectDistrict('All Istanbul')" class="district-option w-full text-left px-3 py-2 rounded-lg hover:bg-teal-50 dark:hover:bg-slate-800 font-semibold">All Istanbul</button>
                        @foreach(['Adalar','Arnavutköy','Ataşehir','Avcılar','Bağcılar','Bahçelievler','Bakırköy','Başakşehir','Bayrampaşa','Beşiktaş','Beykoz','Beylikdüzü','Beyoğlu','Büyükçekmece','Çatalca','Çekmeköy','Esenler','Esenyurt','Eyüpsultan','Fatih','Gaziosmanpaşa','Güngören','Kadıköy','Kağıthane','Kartal','Küçükçekmece','Maltepe','Pendik','Sancaktepe','Sarıyer','Silivri','Şile','Şişli','Sultanbeyli','Sultangazi','Tuzla','Ümraniye','Üsküdar','Zeytinburnu'] as $district)
                            <button type="button" onclick="selectDistrict(@js($district))" class="district-option w-full text-left px-3 py-2 rounded-lg hover:bg-teal-50 dark:hover:bg-slate-800">{{ $district }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <nav class="hidden lg:flex items-center gap-1" id="desktop-nav">
            <a href="{{ route('home') }}" class="px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Home</a>
            <a href="{{ route('home') }}#providers" class="px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Services</a>
            <a href="{{ route('providers.index') }}" class="px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Providers</a>
            @auth
                @php($unreadNotificationsCount = auth()->user()->unreadNotifications()->count())
                <a href="{{ route('notifications.index') }}" class="relative px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    Notifications
                    @if($unreadNotificationsCount > 0)<span class="ml-1 inline-flex min-w-5 h-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">{{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}</span>@endif
                </a>
                @php($unreadMessagesCount = \App\Models\BookingMessage::query()->whereNull('read_at')->where('sender_id', '!=', auth()->id())->whereHas('booking', function ($bookingQuery) { $bookingQuery->where('user_id', auth()->id())->orWhereHas('service.providers', function ($providerQuery) { $providerQuery->where('provider_applications.user_id', auth()->id())->where('provider_applications.status', \App\Models\ProviderApplication::STATUS_APPROVED); }); })->count())
                <a href="{{ route('messages.index') }}" class="relative px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    Messages
                    @if($unreadMessagesCount > 0)<span class="ml-1 inline-flex min-w-5 h-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">{{ $unreadMessagesCount > 99 ? '99+' : $unreadMessagesCount }}</span>@endif
                </a>
                <a href="{{ route('bookings.view') }}" class="px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">My Bookings</a>
                <a href="{{ route('profile.edit') }}" class="px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">My Profile</a>
                <a href="{{ route('provider-application.create') }}" class="px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Become a Provider</a>
                @if(\App\Models\ProviderApplication::query()->where('user_id', auth()->id())->where('status', \App\Models\ProviderApplication::STATUS_APPROVED)->exists())
                    <a href="{{ route('provider.dashboard') }}" class="px-3 py-2 rounded-xl text-sm font-bold text-homely-teal hover:bg-teal-50 dark:hover:bg-slate-800">Provider Dashboard</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-xl text-sm font-bold text-amber-700 dark:text-amber-400 bg-amber-50 dark:bg-amber-950/50">Admin Panel</a>
                @endif
            @endauth
        </nav>
        <div class="flex items-center gap-2">
            <button type="button" id="mobile-navigation-toggle" class="lg:hidden p-2 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300" onclick="toggleMobileNavigation()" aria-label="Toggle navigation" aria-controls="mobile-navigation" aria-expanded="false"><i data-lucide="menu" class="w-5 h-5"></i></button>
            <button type="button" onclick="toggleHomelyTheme()" class="p-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-homely-teal transition" title="Toggle Dark/Light Mode" aria-label="Toggle Dark/Light Mode"><i id="theme-icon" data-lucide="moon" class="w-4 h-4"></i></button>
            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('bookings.view') }}" class="hidden sm:inline text-xs font-bold text-slate-700 dark:text-slate-200">{{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-600 dark:text-slate-300">Log Out</button></form>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Log In</a>
                    <a href="{{ route('register') }}" class="px-3.5 py-2 rounded-xl bg-homely-teal hover:bg-homely-tealHover text-white text-xs font-bold shadow-sm transition">Sign Up</a>
                @endauth
            </div>
        </div>
    </div>
    <nav id="mobile-navigation" class="hidden lg:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-3 space-y-1" aria-label="Mobile navigation">
        <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">Home</a>
        <a href="{{ route('home') }}#providers" class="block rounded-xl px-3 py-2.5 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">Services</a>
        <a href="{{ route('providers.index') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">Providers</a>
        @auth
            <a href="{{ route('bookings.view') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">My Bookings</a>
            <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">My Profile</a>
            <a href="{{ route('notifications.index') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">
                <span>Notifications</span>
                @php($mobileUnreadNotifications = auth()->user()->unreadNotifications()->count())
                @if($mobileUnreadNotifications > 0)<span class="rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-bold text-white">{{ $mobileUnreadNotifications > 99 ? '99+' : $mobileUnreadNotifications }}</span>@endif
            </a>
            <a href="{{ route('messages.index') }}" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">
                <span>Messages</span>
                @if(($unreadMessagesCount ?? 0) > 0)<span class="rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-bold text-white">{{ $unreadMessagesCount > 99 ? '99+' : $unreadMessagesCount }}</span>@endif
            </a>
            <a href="{{ route('provider-application.create') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">Become a Provider</a>
            @if(\App\Models\ProviderApplication::query()->where('user_id', auth()->id())->where('status', \App\Models\ProviderApplication::STATUS_APPROVED)->exists())
                <a href="{{ route('provider.dashboard') }}" class="block rounded-xl px-3 py-2.5 text-sm font-bold text-homely-teal hover:bg-teal-50 dark:hover:bg-slate-800">Provider Dashboard</a>
            @endif
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2.5 text-sm font-bold text-amber-700 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-slate-800">Admin Panel</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold hover:bg-slate-100 dark:hover:bg-slate-800">Log In</a>
            <a href="{{ route('register') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-homely-teal hover:bg-teal-50 dark:hover:bg-slate-800">Sign Up</a>
        @endauth
    </nav>
</header>
<script>
function setMobileNavigationOpen(isOpen){const menu=document.getElementById('mobile-navigation');const button=document.getElementById('mobile-navigation-toggle');if(!menu||!button)return;menu.classList.toggle('hidden',!isOpen);button.setAttribute('aria-expanded',String(isOpen));button.setAttribute('aria-label',isOpen?'Close navigation':'Open navigation');}
function toggleMobileNavigation(){const menu=document.getElementById('mobile-navigation');if(!menu)return;setMobileNavigationOpen(menu.classList.contains('hidden'));}
document.addEventListener('DOMContentLoaded',()=>{const menu=document.getElementById('mobile-navigation');if(!menu)return;menu.querySelectorAll('a').forEach(link=>link.addEventListener('click',()=>setMobileNavigationOpen(false)));document.addEventListener('keydown',event=>{if(event.key==='Escape'&&!menu.classList.contains('hidden')){setMobileNavigationOpen(false);document.getElementById('mobile-navigation-toggle')?.focus();}});});
function filterDistrictOptions(){const input=document.getElementById('district-search-input');if(!input)return;const q=input.value.toLowerCase();document.querySelectorAll('.district-option').forEach(el=>el.classList.toggle('hidden',!el.textContent.toLowerCase().includes(q)));}
function selectDistrict(d){document.getElementById('navbar-location-label').textContent=d==='All Istanbul'?d:d+', Istanbul';document.getElementById('location-dropdown-menu').classList.add('hidden');sessionStorage.setItem('homely_district',d);}
function toggleHomelyTheme(){const dark=document.documentElement.classList.toggle('dark');document.documentElement.classList.toggle('light',!dark);localStorage.setItem('homely-theme',dark?'dark':'light');const icon=document.getElementById('theme-icon');if(icon){icon.setAttribute('data-lucide',dark?'sun':'moon');if(window.lucide)lucide.createIcons();}}
(function(){const d=localStorage.getItem('homely-theme');if(d==='dark')document.documentElement.classList.add('dark');const area=sessionStorage.getItem('homely_district');if(area){const label=document.getElementById('navbar-location-label');if(label)label.textContent=area==='All Istanbul'?area:area+', Istanbul';}})();
document.addEventListener('click',e=>{const w=document.getElementById('location-dropdown-wrapper');const m=document.getElementById('location-dropdown-menu');if(w&&m&&!w.contains(e.target))m.classList.add('hidden');});
</script>
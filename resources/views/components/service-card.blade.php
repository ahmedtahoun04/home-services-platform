@props(['service','favorite','reviews'])
<article data-category="{{ $service->category }}" data-price="{{ $service->price }}" data-rating="{{ $service->rating }}" data-response="{{ $service->response_minutes ?? 9999 }}" data-search="{{ $service->name }} {{ $service->providerName() }} {{ $service->category }}" data-description="{{ $service->description }}" class="relative group cursor-pointer bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-card hover:shadow-soft hover:border-homely-teal overflow-hidden flex flex-col justify-between transition">
  <div>
    <!-- Cover Image + Favorite Heart -->
    <div class="relative h-44 bg-slate-200 dark:bg-slate-800 overflow-hidden">
      <img src="{{ $service->cover() }}" alt="" onerror="this.hidden=true" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
      <form action="{{ auth()->check() ? route('favorite',$service) : route('login') }}" method="{{ auth()->check() ? 'POST' : 'GET' }}">
                @auth @csrf @endauth
                <button aria-label="Save favorite" aria-pressed="{{ $favorite ? 'true' : 'false' }}" class="z-10 absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 dark:bg-slate-900/85 backdrop-blur flex items-center justify-center shadow-sm hover:scale-105 transition" title="Save Favorite">
        <i data-lucide="heart" class="w-4 h-4 {{ $favorite ? 'fill-rose-500 text-rose-500' : 'text-slate-600 dark:text-slate-300' }}"></i>
      </button>
              </form>
      <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-slate-900/75 backdrop-blur text-white text-[11px] font-bold flex items-center gap-1">
        <i data-lucide="badge-check" class="w-3.5 h-3.5 text-teal-400"></i> {{ $service->category }}
      </span>
      @if($service->response_minutes)
      <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-full bg-white/95 dark:bg-slate-900/90 text-homely-teal text-[11px] font-bold flex items-center gap-1 shadow-xs">
        <i data-lucide="zap" class="w-3 h-3"></i> {{ $service->response_minutes ? '~'.$service->response_minutes.' min' : '—' }} response
      </span>
      @endif
    </div>

    <!-- Card Body -->
    <div class="p-4">
      <div class="flex items-center gap-2.5 mb-2.5">
        @if($service->avatar)
            <img src="{{ $service->imageUrl($service->avatar) }}" alt="" onerror="this.hidden=true" class="w-9 h-9 rounded-full object-cover border border-slate-200 dark:border-slate-700" />
          @endif
        <div class="min-w-0">
          <div class="text-sm font-extrabold text-slate-900 dark:text-white truncate">{{ $service->providerName() }}</div>
          <div class="text-[11px] font-semibold text-homely-teal">{{ $service->category }} • {{ $service->experience ?? '—' }} yrs exp</div>
        </div>
      </div>

      <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200 line-clamp-1 mb-2"><a href="{{ route('service.details',$service->id) }}" class="after:absolute after:inset-0">{{ $service->name }}</a></h3>

      <!-- Languages & Area -->
      <div class="flex flex-wrap items-center gap-1.5 mb-3">
        @foreach($service->languages ?? [] as $language)
                  <span class="px-2 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-[10px] font-bold">{{ $language }}</span>
                @endforeach
        <span class="text-[11px] text-slate-400 truncate max-w-[160px]"><i data-lucide="map-pin" class="w-3 h-3 inline -mt-0.5"></i> {{ implode(', ', $service->areas ?: ['All Istanbul']) }}</span>
      </div>
    </div>
  </div>

  <!-- Footer: Price & Rating -->
  <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
    <div class="text-lg font-extrabold text-slate-900 dark:text-white">${{ $service->price }}</div>
    <div class="flex items-center gap-1 text-xs font-bold text-slate-700 dark:text-slate-200">
      <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i>
      <span>{{ $service->rating }}</span>
      <span class="text-slate-400 font-medium">({{ $reviews }} {{ Str::plural('review',$reviews) }})</span>
    </div>
  </div>
</article>

@props(['name','items','art'])
@php($style = config('homely.categories')[$name] ?? [])
<a href="{{ route('services',['category'=>$name]) }}" class="group cursor-pointer bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-card hover:shadow-soft hover:border-homely-teal overflow-hidden transition">
  <div class="relative h-40 overflow-hidden bg-linear-to-br from-teal-700 to-slate-800">
    <img src="{{ \App\Models\Service::imageUrl($art->get($name)?->photo ?? $style['photo'] ?? $items->first()->cover()) }}" onerror="this.style.display='none'" alt="{{ $name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" />
    <div class="absolute inset-0 bg-linear-to-t from-slate-900/75 via-slate-900/20 to-transparent"></div>
    <div class="absolute top-3.5 left-3.5 w-10 h-10 rounded-2xl bg-white/95 dark:bg-slate-900/90 text-homely-teal flex items-center justify-center shadow-sm">
      <i data-lucide="{{ $art->get($name)?->icon ?? $style['icon'] ?? 'wrench' }}" class="w-5 h-5"></i>
    </div>
    <div class="absolute bottom-3.5 left-4 right-4 flex items-end justify-between text-white">
      <h3 class="text-lg font-extrabold leading-tight">{{ $name }}</h3>
      <span class="px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur text-[11px] font-bold">{{ $items->count() }} {{ Str::plural('service',$items->count()) }}</span>
    </div>
  </div>
  <div class="px-4 py-3 flex items-center justify-between text-xs">
    <span class="text-slate-500 dark:text-slate-400 font-medium">From <strong class="text-slate-900 dark:text-white">${{ number_format($items->min('price'),2) }}</strong></span>
    <span class="font-bold text-homely-teal flex items-center gap-1 group-hover:translate-x-0.5 transition">Explore <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i></span>
  </div>
</a>

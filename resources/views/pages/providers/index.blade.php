@extends('layouts.app')

@section('title', 'Verified Service Providers - Homely')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <span class="text-xs font-bold uppercase tracking-wider text-homely-teal">Homely professionals</span>
        <h1 class="text-3xl font-extrabold mt-2">Verified service providers</h1>
        <p class="text-slate-500 mt-2">Meet professionals whose applications have been approved by Homely.</p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($providers as $provider)
            <article class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm">
                <div class="w-14 h-14 rounded-2xl bg-teal-50 dark:bg-teal-950 text-homely-teal flex items-center justify-center text-xl font-extrabold">
                    {{ mb_strtoupper(mb_substr($provider->user->name, 0, 1)) }}
                </div>
                <h2 class="text-lg font-bold mt-4">{{ $provider->user->name }}</h2>
                <p class="text-sm text-homely-teal font-semibold mt-1">{{ $provider->service_category }}</p>
                <p class="text-sm text-slate-500 mt-2">{{ $provider->district === 'All Istanbul' ? $provider->district : $provider->district.', Istanbul' }} · {{ $provider->experience_years }} years experience</p>
                <p class="text-sm text-slate-600 dark:text-slate-300 mt-4 line-clamp-3">{{ $provider->bio }}</p>
                <a href="{{ route('providers.show', $provider) }}" class="inline-flex mt-5 rounded-xl bg-homely-teal text-white font-bold text-sm px-4 py-2.5 hover:bg-homely-tealHover">View profile</a>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-500">
                No approved providers are available yet.
            </div>
        @endforelse
    </div>
    <div class="mt-8">{{ $providers->links() }}</div>
</section>
@endsection

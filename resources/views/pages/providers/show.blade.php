@extends('layouts.app')

@section('title', $provider->user->name . ' - Homely Provider')

@section('content')
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('providers.index') }}" class="text-sm font-semibold text-homely-teal hover:underline">← All providers</a>
    <div class="mt-5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row gap-5 sm:items-center">
            <div class="w-20 h-20 rounded-3xl bg-teal-50 dark:bg-teal-950 text-homely-teal flex items-center justify-center text-3xl font-extrabold">{{ strtoupper(substr($provider->user->name, 0, 1)) }}</div>
            <div>
                <span class="inline-flex rounded-full bg-emerald-50 text-emerald-700 px-3 py-1 text-xs font-bold">Approved provider</span>
                <h1 class="text-3xl font-extrabold mt-2">{{ $provider->user->name }}</h1>
                <p class="text-homely-teal font-semibold mt-1">{{ $provider->service_category }}</p>
                <p class="text-sm text-slate-500 mt-1">{{ $provider->district }}, Istanbul · {{ $provider->experience_years }} years experience</p>
            </div>
        </div>
        <div class="border-t border-slate-100 dark:border-slate-800 mt-7 pt-6">
            <h2 class="font-bold text-lg">About this professional</h2>
            <p class="text-slate-600 dark:text-slate-300 leading-7 mt-2 whitespace-pre-line">{{ $provider->bio }}</p>
        </div>
        <div class="border-t border-slate-100 dark:border-slate-800 mt-7 pt-6">
            <h2 class="font-bold text-lg mb-4">Services in this category</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                @forelse($services as $service)
                    <a href="{{ route('service.details', $service->id) }}" class="flex gap-4 border border-slate-200 dark:border-slate-700 rounded-2xl p-3 hover:border-homely-teal transition">
                        @if($service->image_path)
                            <img src="{{ asset('storage/' . $service->image_path) }}" alt="{{ $service->name }}" class="w-20 h-20 rounded-xl object-cover">
                        @else
                            <div class="w-20 h-20 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400"><i data-lucide="wrench"></i></div>
                        @endif
                        <div class="min-w-0">
                            <h3 class="font-bold">{{ $service->name }}</h3>
                            <p class="text-sm text-slate-500 mt-1 line-clamp-2">{{ $service->description }}</p>
                            <p class="text-sm font-bold mt-2">$ {{ number_format((float) $service->price, 2) }}</p>
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">There are no active services in this provider's category yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection

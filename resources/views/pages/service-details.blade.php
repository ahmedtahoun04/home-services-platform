@extends('layouts.app')

@section('title', $service->name . ' - Homely')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('home') }}" class="inline-flex items-center text-xs font-semibold text-tealPrimary hover:underline mb-6">← Back to All Services</a>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <section class="lg:col-span-7 space-y-6">
            <div class="flex items-center gap-3">
                <span class="text-xs bg-teal-50 text-tealPrimary font-bold px-3 py-1 rounded-full uppercase">{{ $service->category }}</span>
                <span class="text-xs text-slate-500 font-semibold">⭐ {{ number_format((float) $service->rating, 1) }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $service->name }}</h1>
            <div class="min-h-64 bg-teal-50 rounded-2xl flex items-center justify-center border border-teal-100 p-10">
                <p class="text-sm font-semibold text-tealPrimary">{{ $service->category }} service</p>
            </div>
            <div class="space-y-3">
                <h2 class="text-lg font-bold text-slate-800">About this service</h2>
                <p class="text-sm leading-7 text-slate-600">{{ $service->description ?: 'Professional home service delivered by a trusted local specialist.' }}</p>
            </div>
            <div class="bg-slate-50 rounded-xl p-5">
                <span class="text-xs text-slate-500 block mb-1">Starting price</span>
                <span class="text-2xl font-extrabold text-slate-900">${{ number_format((float) $service->price, 2) }}</span>
            </div>
        </section>
        <div class="lg:col-span-5"><x-booking-form :service="$service" /></div>
    </div>
</div>
@endsection

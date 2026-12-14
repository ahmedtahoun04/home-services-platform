@extends('layouts.admin')

@section('title', 'Admin Dashboard - homely')

@section('content')
    <h1 class="text-2xl font-bold text-slate-900 mb-1">Admin Dashboard</h1>
    <p class="text-sm text-slate-500 mb-8">Signed in as {{ auth()->user()->name }}.</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">All services</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $serviceCount }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $activeServiceCount }} active and visible to customers</p>
            <a href="{{ route('admin.pages.services') }}" class="inline-block mt-4 text-sm font-semibold text-tealPrimary hover:underline">Manage services</a>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total bookings</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $bookingCount }}</p>
            <a href="{{ route('admin.pages.bookings') }}" class="inline-block mt-4 text-sm font-semibold text-tealPrimary hover:underline">View bookings</a>
        </div>
        <div class="bg-white rounded-xl border border-amber-200 p-6 shadow-sm">
            <p class="text-xs font-semibold text-amber-700 uppercase tracking-wider">Pending bookings</p>
            <p class="text-3xl font-extrabold text-amber-700 mt-2">{{ $pendingBookingCount }}</p>
            <a href="{{ route('admin.pages.bookings') }}?status=Pending" class="inline-block mt-4 text-sm font-semibold text-tealPrimary hover:underline">Review requests</a>
        </div>
        <div class="bg-slate-900 rounded-xl p-6 shadow-sm text-white">
            <p class="text-xs font-semibold text-slate-300 uppercase tracking-wider">Admin actions</p>
            <p class="text-sm text-slate-200 mt-3">Review customer requests and keep the service catalog up to date.</p>
            <a href="{{ route('admin.pages.bookings') }}" class="inline-block mt-4 text-sm font-semibold text-teal-300 hover:underline">Open management</a>
        </div>
    </div>@endsection

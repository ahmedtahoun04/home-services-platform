@extends('layouts.admin')

@section('title', 'Provider Applications - Homely')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-slate-900">Provider applications</h1>
    <p class="text-sm text-slate-500 mt-1">Review professionals who want to offer services on Homely.</p>
</div>
@if(session('success'))<div class="mb-4 rounded-xl bg-emerald-50 text-emerald-800 p-3 text-sm">{{ session('success') }}</div>@endif
<div class="space-y-4">
@forelse($applications as $application)
    <article class="bg-white border border-slate-200 rounded-2xl p-5">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-slate-900">{{ $application->user->name }}</h2>
                <p class="text-sm text-slate-500">{{ $application->user->email }} · {{ $application->phone }}</p>
                <p class="text-sm font-semibold text-teal-700 mt-2">{{ $application->service_category }} · {{ $application->district }} · {{ $application->experience_years }} years experience</p>
            </div>
            <span class="text-xs font-bold uppercase rounded-full px-3 py-1 {{ $application->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($application->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">{{ $application->status }}</span>
        </div>
        <p class="text-sm text-slate-700 leading-6 mt-4">{{ $application->bio }}</p>
        @if($application->status === 'approved')
            <form method="POST" action="{{ route('admin.providers.services', $application) }}" class="mt-5 border-t border-slate-100 pt-4">
                @csrf @method('PUT')
                <h3 class="font-bold text-sm text-slate-900 mb-3">Assign services to this provider</h3>
                @if($application->availableServices->isNotEmpty())
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-2">
                        @foreach($application->availableServices as $service)
                            <label class="flex items-center gap-2 rounded-lg border border-slate-200 p-3 text-sm">
                                <input type="checkbox" name="service_ids[]" value="{{ $service->id }}" @checked(in_array($service->id, old('service_ids', $application->services->pluck('id')->all())))>
                                <span>{{ $service->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <button class="mt-3 rounded-lg bg-teal-700 text-white px-4 py-2 text-sm font-bold">Save assigned services</button>
                @else
                    <p class="text-sm text-slate-500">No active services exist in this category yet. Add a service first.</p>
                @endif
            </form>
        @endif
        @if($application->status === 'pending')
        <div class="flex gap-2 mt-4">
            @foreach(['approved' => 'Approve', 'rejected' => 'Reject'] as $status => $label)
            <form method="POST" action="{{ route('admin.providers.update', $application) }}">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="{{ $status }}">
                <button class="rounded-lg px-4 py-2 text-sm font-bold {{ $status === 'approved' ? 'bg-emerald-600 text-white' : 'bg-red-50 text-red-700' }}">{{ $label }}</button>
            </form>
            @endforeach
        </div>
        @endif
    </article>
@empty
    <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center text-slate-500">No provider applications yet.</div>
@endforelse
</div>
<div class="mt-6">{{ $applications->links() }}</div>
@endsection

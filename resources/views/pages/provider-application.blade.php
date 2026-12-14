@extends('layouts.app')

@section('title', 'Become a Provider - Homely')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl shadow-soft p-6 sm:p-8">
        <span class="text-xs font-bold uppercase tracking-wider text-homely-teal">Homely professionals</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold mt-2">Become a service provider</h1>
        <p class="text-sm text-slate-500 mt-2 mb-6">Tell us about your experience and the services you offer in Istanbul. Your application will be reviewed by our team.</p>

        @if(session('success'))<div class="mb-4 rounded-xl bg-emerald-50 text-emerald-800 p-3 text-sm">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="mb-4 rounded-xl bg-red-50 text-red-800 p-3 text-sm">{{ session('error') }}</div>@endif
        @if($application)
            <div class="mb-5 rounded-xl bg-slate-50 dark:bg-slate-800 p-4 text-sm">
                Current application status:
                <strong class="uppercase {{ $application->status === 'approved' ? 'text-emerald-600' : ($application->status === 'rejected' ? 'text-red-600' : 'text-amber-600') }}">{{ $application->status }}</strong>
                @if($application->status === 'pending') — You can update your application while it is under review. @endif
            </div>
        @endif

        @if(!$application || $application->status !== 'approved')
        <form method="POST" action="{{ route('provider-application.store') }}" class="space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <label class="block text-sm font-semibold">Phone number
                    <input name="phone" value="{{ old('phone', $application->phone ?? '') }}" required maxlength="30" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5">
                    @error('phone')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm font-semibold">Service category
                    <select name="service_category" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5">
                        <option value="">Choose category</option>
                        @foreach(['Plumbing','Electrical','Cleaning','HVAC & Boiler','Landscape Design','Painting & Handyman'] as $category)
                            <option value="{{ $category }}" @selected(old('service_category', $application->service_category ?? '') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                    @error('service_category')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm font-semibold">Years of experience
                    <input type="number" name="experience_years" min="0" max="60" value="{{ old('experience_years', $application->experience_years ?? 0) }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5">
                    @error('experience_years')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                </label>
                <label class="block text-sm font-semibold">Istanbul district
                    <input name="district" value="{{ old('district', $application->district ?? '') }}" required maxlength="100" placeholder="e.g. Şişli" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5">
                    @error('district')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                </label>
            </div>
            <label class="block text-sm font-semibold">Professional bio
                <textarea name="bio" rows="5" required minlength="30" maxlength="2000" class="mt-1 w-full rounded-xl border border-slate-300 px-3 py-2.5">{{ old('bio', $application->bio ?? '') }}</textarea>
                <span class="block text-xs text-slate-500 mt-1">At least 30 characters. Describe your skills, experience and work approach.</span>
                @error('bio')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
            </label>
            <button class="rounded-xl bg-homely-teal hover:bg-homely-tealHover text-white font-bold px-6 py-3">Submit application</button>
        </form>
        @endif
    </div>
</section>
@endsection

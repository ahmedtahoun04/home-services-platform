@extends('layouts.app')
@section('title', 'My profile')
@section('content')
<form id="profile-logout" action="{{ route('logout') }}" method="POST">@csrf</form>
<section id="view-profile"  class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fade-in">
  <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">My Profile</h1>
      <p class="text-sm text-slate-500 dark:text-slate-400">Manage your personal info, appearance, and provider application.</p>
    </div>
    <button form="profile-logout" class="px-4 py-2 rounded-xl bg-rose-50 dark:bg-rose-950/50 hover:bg-rose-100 text-rose-600 dark:text-rose-400 text-xs font-bold flex items-center gap-1.5 transition">
      <i data-lucide="log-out" class="w-4 h-4"></i> Sign Out
    </button>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Left: Profile Edit Form -->
    <div class="lg:col-span-7 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-card p-6">
      <h2 class="text-lg font-bold text-slate-900 dark:text-white mb-4">Edit Personal Information</h2>
      <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('patch')
        <div class="flex gap-3 items-center">
            <x-avatar :user="$user" class="size-14" />
            <label class="min-w-0 text-xs">Upload photo (JPG, PNG or WebP, up to 2 MB)
              <input name="image" type="file" accept="image/jpeg,image/png,image/webp" class="field mt-1">
            </label>
        </div>
        <input class="field" type="url" name="avatar" placeholder="Or paste an HTTPS photo URL" value="{{ old('avatar',$user->profile['avatar'] ?? '') }}">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
      <div>
        <label for="prof-name" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1">Full Name</label>
        <input id="prof-name" name="name" value="{{ old('name',$user->name) }}" type="text" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm" />
      </div>
      <div>
        <label for="prof-phone" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1">Phone Number</label>
        <input id="prof-phone" name="phone" value="{{ old('phone',$user->profile['phone'] ?? '') }}" type="tel" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm" />
      </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
      <div>
        <label for="prof-email" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1">Email</label>
        <input id="prof-email" name="email" value="{{ old('email',$user->email) }}" type="email" required class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm" />
      </div>
      <div>
        <label for="prof-district" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1">Istanbul District</label>
        <select id="prof-district" name="district" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm">
                @foreach(config('homely.districts') as $area)
                    <option @selected($area === old('district',$user->profile['district'] ?? null))>{{ $area }}</option>
                @endforeach
            </select>
      </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
      <div>
        <label for="prof-address" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1">Full Street Address</label>
        <input id="prof-address" name="address" value="{{ old('address',$user->profile['address'] ?? '') }}" type="text" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm" />
      </div>
      <div>
        <label for="prof-language" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1">Preferred Language</label>
        <select id="prof-language" name="language" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm">
          @foreach(['English','Turkish','Arabic','German'] as $lang)
                  <option @selected($lang === ($user->profile['language'] ?? null))>{{ $lang }}</option>
                @endforeach
        </select>
      </div>
    </div>
    <details class="rounded-xl border border-slate-200 dark:border-slate-700 p-4">
        <summary class="cursor-pointer text-sm font-semibold">Change password</summary>
        <div class="mt-4 space-y-3 text-sm">
            <label class="block">Current password
                <input type="password" name="current_password" class="field mt-1" autocomplete="current-password">
            </label>
            <label class="block">New password (at least 8 characters)
                <input type="password" name="password" class="field mt-1" minlength="8" autocomplete="new-password">
            </label>
            <label class="block">Confirm new password
                <input type="password" name="password_confirmation" class="field mt-1" minlength="8" autocomplete="new-password">
            </label>
        </div>
    </details>
    <button type="submit" class="px-5 py-2.5 rounded-xl bg-homely-teal hover:bg-homely-tealHover text-white text-xs font-bold shadow-sm transition">Save Changes</button>
  </form>
</div>

<!-- Right: Appearance + 11. Become a Provider Card -->
<div class="lg:col-span-5 space-y-5">
  <!-- Appearance Sync -->
  <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-card p-5">
    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Appearance</h3>
    <div class="grid grid-cols-2 gap-2 bg-slate-100 dark:bg-slate-800 p-1 rounded-xl">
      <button id="prof-theme-light" data-theme="light" class="bg-white text-slate-900 dark:bg-transparent dark:text-slate-400 py-2 rounded-lg text-xs font-bold flex items-center justify-center gap-1.5 transition">
        <i data-lucide="sun" class="w-3.5 h-3.5"></i> Light Mode
      </button>
      <button id="prof-theme-dark" data-theme="dark" class="dark:bg-slate-900 dark:text-white py-2 rounded-lg text-xs font-bold flex items-center justify-center gap-1.5 transition">
        <i data-lucide="moon" class="w-3.5 h-3.5"></i> Dark Mode
      </button>
    </div>
  </div>

  <!-- 11. Become a Service Provider Section -->
  <div id="provider-application-card" class="bg-linear-to-br from-teal-50 to-emerald-50/60 dark:from-slate-900 dark:to-teal-950/30 rounded-3xl border border-teal-200 dark:border-teal-800 p-6 shadow-card">
        <h3 class="font-bold mb-3">Become a Service Provider</h3>
        @if($application)
            <p>Application status <strong>{{ ucfirst($application->status) }}</strong></p>
            @if($application->status === 'approved')
                <a href="{{ route('provider.dashboard') }}" class="primary mt-3">Provider dashboard</a>
            @elseif(!$application->listing)
                <a href="{{ route('provider-application.create') }}" class="btn mt-3">Update application</a>
            @endif
        @elseif($categories->isNotEmpty())
            <button class="primary" data-open="application">Apply Now</button>
            <a class="block mt-3 text-sm font-semibold text-homely-teal" href="{{ route('provider-application.create') }}">Apply to join an existing service</a>
            @include('components.provider-application')
        @else
            <p class="muted">Applications open when service categories are available.</p>
        @endif
        </div>
        <section class="panel">
          <h3 class="font-bold mb-2">Saved services</h3>
          @forelse($favorites as $item)
            <a class="block py-2 text-homely-teal text-sm" href="{{ route('service.details',$item) }}">{{ $item->name }}</a>
          @empty
            <p class="muted">Tap the heart on a service to save it here.</p>
          @endforelse
        </section>
    </div>
  </div>
</section>
@endsection

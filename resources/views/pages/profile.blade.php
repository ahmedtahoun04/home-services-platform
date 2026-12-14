@extends('layouts.app')

@section('title', 'My Profile - Homely')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-7">
        <p class="text-xs font-bold uppercase tracking-widest text-homely-teal">Account settings</p>
        <h1 class="text-3xl font-extrabold mt-2">My Profile</h1>
        <p class="text-sm text-slate-500 mt-2">Manage your account details and password.</p>
    </div>

    @if(session('success'))
        <div role="status" class="mb-5 rounded-xl bg-emerald-50 text-emerald-800 px-4 py-3 text-sm">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div role="alert" class="mb-5 rounded-xl bg-rose-50 text-rose-700 px-4 py-3 text-sm">
            <p class="font-bold">Please check the information below.</p>
            <ul class="mt-2 list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-8 space-y-5 shadow-soft">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="block text-sm font-semibold mb-2">Full name</label>
            <input id="name" name="name" type="text" required maxlength="255" value="{{ old('name', $user->name) }}" autocomplete="name" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-4 py-3 text-sm focus:outline-none focus:border-homely-teal">
            @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="block text-sm font-semibold mb-2">Email address</label>
            <input id="email" name="email" type="email" required maxlength="255" value="{{ old('email', $user->email) }}" autocomplete="email" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-4 py-3 text-sm focus:outline-none focus:border-homely-teal">
            @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="border-t border-slate-200 dark:border-slate-800 pt-5">
            <h2 class="font-bold">Change password</h2>
            <p class="text-xs text-slate-500 mt-1">Leave these fields blank if you do not want to change your password.</p>
        </div>
        <div>
            <label for="current_password" class="block text-sm font-semibold mb-2">Current password</label>
            <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-4 py-3 text-sm focus:outline-none focus:border-homely-teal">
            @error('current_password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-semibold mb-2">New password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-4 py-3 text-sm focus:outline-none focus:border-homely-teal">
                @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold mb-2">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-4 py-3 text-sm focus:outline-none focus:border-homely-teal">
            </div>
        </div>
        <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3 pt-2">
            <a href="{{ route('home') }}" class="inline-flex justify-center rounded-xl border border-slate-200 dark:border-slate-700 px-5 py-3 text-sm font-bold hover:border-homely-teal">Back to home</a>
            <button type="submit" class="rounded-xl bg-homely-teal hover:bg-homely-tealHover px-6 py-3 text-sm font-bold text-white">Save changes</button>
        </div>
    </form>
</section>
@endsection

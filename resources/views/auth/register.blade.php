@extends('layouts.app')
@section('title', 'Sign up')
@section('content')
<section id="view-signup" class="max-w-lg mx-auto px-4 py-10 animate-fade-in">
  <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-soft p-7 sm:p-8">
    <div class="text-center mb-6">
      <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Create Customer Account</h1>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Join Homely to book verified home services in Istanbul</p>
    </div>

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="signup-name" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Full Name *</label>
          <input id="signup-name" name="name" value="{{ old('name') }}" type="text" required placeholder="e.g., Leyla Demir" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal" />
        </div>
        <div>
          <label for="signup-phone" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Phone Number *</label>
          <input id="signup-phone" name="phone" value="{{ old('phone') }}" type="tel" required placeholder="+90 5XX XXX XX XX" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal" />
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="signup-email" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Email *</label>
          <input id="signup-email" name="email" value="{{ old('email') }}" type="email" required placeholder="leyla@example.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal" />
        </div>
        <div>
          <label for="signup-district" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Istanbul District *</label>
          <select id="signup-district" name="district" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal">
                @foreach(config('homely.districts') as $area)
                    <option @selected($area === old('district',session('district')))>{{ $area }}</option>
                @endforeach
            </select>
        </div>
      </div>
      <div>
        <label for="signup-password" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Password *</label>
        <input id="signup-password" name="password" type="password" required minlength="8" placeholder="Min. 8 characters" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal" />
      </div>
      <div>
        <label for="signup-confirm" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Confirm Password *</label>
        <input id="signup-confirm" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal" />
      </div>
      <button type="submit" class="w-full py-3 rounded-xl bg-homely-teal hover:bg-homely-tealHover text-white font-bold text-sm shadow-sm transition">Sign Up</button>
    </form>

    <p class="text-center text-xs text-slate-500 dark:text-slate-400 mt-5">
      Already have an account? <button data-url="{{ route('login') }}"  class="font-bold text-homely-teal hover:underline">Sign In</button>
    </p>
  </div>
</section>
@endsection

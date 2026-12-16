@extends('layouts.app')
@section('title', 'Log in')
@section('content')
<section id="view-login" class="max-w-md mx-auto px-4 py-12 animate-fade-in">
  <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-soft p-7 sm:p-8">
    <div class="text-center mb-6">
      <div class="w-12 h-12 rounded-2xl bg-homely-teal text-white flex items-center justify-center mx-auto mb-3 shadow-sm">
        <i data-lucide="home" class="w-6 h-6"></i>
      </div>
      <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Welcome back</h1>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Sign in to your Homely Istanbul account</p>
    </div>

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf
      <div>
        <label for="login-email" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Email Address</label>
        <input id="login-email" name="email" value="{{ old('email') }}" autocomplete="email" type="email" required placeholder="you@homely.test" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal" />
      </div>
      <div>
        <label for="login-password" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Password</label>
        <input id="login-password" name="password" autocomplete="current-password" type="password" required placeholder="••••••••" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm focus:outline-none focus:border-homely-teal" />
      </div>
      <div id="login-error" class="hidden p-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-300 text-xs font-semibold"></div>
      <button type="submit" class="w-full py-3 rounded-xl bg-homely-teal hover:bg-homely-tealHover text-white font-bold text-sm shadow-sm transition">Sign In</button>
    </form>
    <p class="text-center text-xs text-slate-500 dark:text-slate-400 mt-5">
      Don't have an account? <button data-url="{{ route('register') }}"  class="font-bold text-homely-teal hover:underline">Create Account</button>
    </p>
  </div>
</section>
@endsection

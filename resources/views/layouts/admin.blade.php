@extends('layouts.app')
@section('content')
<section id="view-admin" class="min-h-screen flex bg-slate-50 dark:bg-slate-950 animate-fade-in">
  <!-- Admin Sidebar -->
  <aside class="w-64 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 hidden lg:flex flex-col justify-between p-4 shrink-0">
    <div>
      <div class="flex items-center gap-2.5 px-2 pb-5 mb-4 border-b border-slate-100 dark:border-slate-800">
        <span class="w-9 h-9 rounded-xl bg-homely-teal text-white flex items-center justify-center shadow-sm"><i data-lucide="shield-check" class="w-5 h-5"></i></span>
        <div>
          <div class="text-lg font-extrabold text-homely-teal leading-none">homely<span class="text-slate-900 dark:text-white">.</span></div>
          <div id="admin-role-badge" class="text-[11px] font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider mt-0.5">Admin Panel</div>
        </div>
      </div>
          <nav class="space-y-1">
              @foreach(['admin.dashboard'=>['layout-dashboard','Dashboard'], 'admin.pages.services'=>['layers','Services by Category'], 'admin.applications'=>['user-check','Provider Apps'], 'messages'=>['message-square','Inbox']] as $name=>[$icon,$label])
                  <a href="{{ route($name) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold hover:text-homely-teal {{ request()->routeIs($name) ? 'active' : '' }}"><i data-lucide="{{ $icon }}" class="size-4"></i>{{ $label }}</a>
              @endforeach
          </nav>
        </div>
        <a href="{{ route('home') }}" class="btn"><i data-lucide="arrow-left" class="size-4"></i> Customer Site</a>
      </aside>
      <div class="grow min-w-0">
        <header class="flex flex-wrap items-center justify-between gap-3 bg-white dark:bg-slate-900 p-4 border-b border-slate-200 dark:border-slate-800">
            <h1 class="font-bold">@yield('title')</h1>
            <div class="flex items-center flex-wrap gap-2">
                @include('components.alerts')
                <button class="btn" data-theme="toggle" aria-label="Toggle theme"><i data-lucide="sun-moon" class="size-4"></i></button>
                @include('components.account-links')
            </div>
            <nav class="lg:hidden flex gap-2 flex-wrap text-sm font-bold text-homely-teal">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.pages.services') }}">Services</a>
                <a href="{{ route('admin.applications') }}">Applications</a>
                <a href="{{ route('messages') }}">Inbox</a>
            </nav>
        </header>
        <div class="p-4 sm:p-8 max-w-7xl w-full mx-auto space-y-6">
            @yield('panel')
        </div>
      </div>
    </section>
@endsection

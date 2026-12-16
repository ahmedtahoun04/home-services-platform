<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home Services') · homely.</title>
    <script>
        try { document.documentElement.classList.toggle('dark', localStorage.getItem('homely-theme') === 'dark') } catch {}
    </script>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 antialiased transition-colors duration-200 selection:bg-teal-100 selection:text-teal-900">
    @unless(request()->routeIs('admin.*'))
        <x-navbar />
    @endunless
    @if(session('success') || $errors->any())
        <div role="alert" class="max-w-3xl mx-auto mt-4 p-4 rounded-2xl text-sm {{ $errors->any() ? 'bg-rose-100 text-rose-900' : 'bg-teal-100 text-teal-900' }}">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
            {{ session('success') }}
        </div>
    @endif
    <main id="app-root">@yield('content')</main>
</body>
</html>

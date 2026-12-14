<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'homely. — Home Services Booking Platform (Istanbul)')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={darkMode:'class',theme:{extend:{fontFamily:{sans:['"Plus Jakarta Sans"','Inter','sans-serif']},colors:{homely:{teal:'#0D9488',tealHover:'#0F766E',tealSoft:'#F0FDFA',coral:'#E88D67',coralHover:'#D97B54',coralSoft:'#FDF3EE'}},boxShadow:{soft:'0 4px 20px -2px rgba(15,23,42,.06),0 2px 6px -1px rgba(15,23,42,.04)',card:'0 1px 3px 0 rgba(15,23,42,.05),0 1px 2px -1px rgba(15,23,42,.03)'}}}};</script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body{font-family:'Plus Jakarta Sans','Inter',sans-serif}
        /* Keep form values readable when the site is in dark mode but forms use light surfaces. */
        input, textarea, select { color: #0f172a; }
        input::placeholder, textarea::placeholder { color: #94a3b8; opacity: 1; }
        input:-webkit-autofill, input:-webkit-autofill:hover, input:-webkit-autofill:focus {
            -webkit-text-fill-color: #0f172a;
            transition: background-color 9999s ease-in-out 0s;
        }
        .coral-selected-day{position:relative;background-color:#E88D67!important;color:#fff!important;overflow:hidden}
        .coral-selected-day:after{content:'';position:absolute;top:0;right:0;width:10px;height:10px;background:linear-gradient(225deg,#fff 48%,rgba(15,23,42,.16) 50%,#D97B54 52%);border-bottom-left-radius:3px}
        .date-badge-corner{position:relative;overflow:hidden}.date-badge-corner:after{content:'';position:absolute;top:0;right:0;width:10px;height:10px;background:#E88D67;border-bottom-left-radius:4px}
        ::-webkit-scrollbar{width:6px;height:6px}::-webkit-scrollbar-track{background:transparent}::-webkit-scrollbar-thumb{background:#CBD5E1;border-radius:9999px}.dark ::-webkit-scrollbar-thumb{background:#475569}
        @keyframes fadeIn{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}.animate-fade-in{animation:fadeIn .2s ease-out forwards}
        .no-scrollbar::-webkit-scrollbar{display:none}.no-scrollbar{-ms-overflow-style:none;scrollbar-width:none}
    </style>
    <script>try{if(localStorage.getItem('homely-theme')==='dark')document.documentElement.classList.add('dark')}catch(e){}</script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 antialiased transition-colors duration-200 selection:bg-teal-100 selection:text-teal-900 flex flex-col">
    <x-navbar />
    <main class="flex-grow">@yield('content')</main>
    <x-footer />
    <script>document.addEventListener('DOMContentLoaded',()=>{if(window.lucide)lucide.createIcons()})</script>
    @stack('scripts')
</body>
</html>
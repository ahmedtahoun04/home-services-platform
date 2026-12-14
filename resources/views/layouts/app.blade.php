<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'homely. — Home Services Booking Platform')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'] },
                    colors: { homely: { teal: '#0D9488', tealHover: '#0F766E', coral: '#E88D67' } },
                    boxShadow: { soft: '0 4px 20px -2px rgba(15, 23, 42, 0.06), 0 2px 6px -1px rgba(15, 23, 42, 0.04)' }
                }
            }
        }
    </script>
    <style>body{font-family:'Plus Jakarta Sans','Inter',sans-serif}html{scroll-behavior:smooth}::selection{background:#ccfbf1;color:#134e4a}</style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased flex flex-col min-h-screen">
    <x-navbar />
    <main class="flex-grow">@yield('content')</main>
    <x-footer />
</body>
</html>
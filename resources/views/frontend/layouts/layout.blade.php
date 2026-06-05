<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sakura SoftTech — We build scalable, high-performance web applications with Laravel, modern DevOps, and cutting-edge technologies.">
    <meta name="theme-color" content="#4f46e5">
    <title>@yield('title', 'Sakura IT Solutions — Expert Laravel & Full-Stack Development')</title>

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Modern Font: Outfit (Very clean, geometric, 2026 tech trend) -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- AOS for scroll animations -->
    <link rel="preload" href="https://unpkg.com/aos@next/dist/aos.css" as="style">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <!-- Font Awesome -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Devicons for technology logos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@v2.15.1/devicon.min.css">

    <!-- Vite Assets (Tailwind v4 is handled here) -->
    @vite(['resources/css/frontend/app.css'])

    <!-- Inline script to prevent dark mode flash -->
    <script>
        (function() {
            const saved = localStorage.getItem('sakura-theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            /* Smooth transition for theme toggle */
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Modern subtle grid background for light mode */
        .bg-grid-light {
            background-image: linear-gradient(to right, rgba(0,0,0,0.05) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(0,0,0,0.05) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Modern subtle grid background for dark mode */
        .bg-grid-dark {
            background-image: linear-gradient(to right, rgba(255,255,255,0.05) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(255,255,255,0.05) 1px, transparent 1px);
            background-size: 40px 40px;
        }
    </style>

    {{-- Page styles --}}
    @stack('styles')
</head>

<body class="antialiased bg-slate-50 text-slate-900 dark:bg-[#0B0F19] dark:text-slate-100 overflow-x-hidden selection:bg-indigo-500 selection:text-white">

    {{-- Header --}}
    @includeIf('frontend.partials.header')

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @includeIf('frontend.partials.footer')

    <!-- Scroll to Top Button (must be before script.js so DOM element exists when JS runs) -->
    <button id="scrollToTopBtn" aria-label="Scroll to top" class="fixed bottom-8 right-8 z-[9999] w-12 h-12 rounded-full bg-indigo-600 hover:bg-indigo-700 text-white shadow-lg shadow-indigo-500/30 flex items-center justify-center cursor-pointer focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
        <i class="fas fa-arrow-up pointer-events-none"></i>
    </button>

    <!-- Frontend custom JS for navbar and dark mode -->
    <script src="{{ asset('frontend/js/script.js')}}"></script>

    <!-- AOS Init -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, duration: 800, easing: 'ease-out-cubic', offset: 50 });
    </script>

    {{-- Page scripts --}}
    @stack('scripts')
</body>

</html>

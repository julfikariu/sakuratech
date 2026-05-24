<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Denied</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="h-full bg-slate-50 text-slate-900 antialiased flex items-center justify-center p-4">

    <div class="max-w-md w-full text-center">
        <div class="relative flex justify-center mb-8">
            <div class="absolute inset-0 -mt-4 bg-red-500/10 blur-xl h-28 w-28 rounded-full mx-auto"></div>

            <div class="relative bg-white border border-slate-100 p-5 rounded-2xl shadow-sm text-red-500">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
            </div>
        </div>

        <div class="space-y-3">
            <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-50 px-2 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/10">
                Error Code 403
            </span>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                Access Forbidden
            </h1>
            <p class="text-base leading-7 text-slate-600 px-4">
                {{-- লারাভেলের গেট বা অবোর্ট মেসেজ দেখাবে, না থাকলে ডিফল্ট মেসেজ --}}
                {{ $exception->getMessage() ?: "Sorry, you don't have the required permissions to access this resource or page." }}
            </p>
        </div>

        <div class="mt-6 p-4 rounded-xl bg-slate-100/80 border border-slate-200/50 text-xs text-left text-slate-500 space-y-1">
            <p class="font-medium text-slate-700">Why am I seeing this?</p>
            <p>Your user role doesn't have the specific permission flag required for this URL. If you believe this is a mistake, please contact your system administrator.</p>
        </div>

        <div class="mt-8 flex items-center justify-center gap-x-4">
            <button onclick="window.history.back()" class="inline-flex items-center gap-x-1.5 rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7M3 12h18" />
                </svg>
                Go Back
            </button>

            <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-x-1.5 rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                Dashboard
            </a>
        </div>

        <div class="mt-16 text-xs text-slate-400">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </div>

</body>
</html>

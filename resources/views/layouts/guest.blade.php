<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'نظام إدارة المخزن')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #000000;
            color: #ffffff;
        }
    </style>
</head>
<body class="min-h-screen bg-black text-white antialiased selection:bg-indigo-600 selection:text-white">
    <main class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="mb-6">
            <a href="{{ route('welcome') }}" class="flex items-center gap-2.5 text-lg font-extrabold text-white">
                <x-application-logo class="h-8 w-8 fill-current text-indigo-500" />
                <span>إدارة المخزن</span>
            </a>
        </div>

        <div class="w-full max-w-md rounded-2xl border border-neutral-900 bg-neutral-950 p-6 sm:p-8">
            @yield('content')
        </div>
    </main>
</body>
</html>
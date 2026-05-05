<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-[Inter] antialiased text-gray-100 bg-[#0a0f1c]">

    {{-- Background Grid --}}
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-br from-[#0b1220] via-[#0a0f1c] to-[#0f172a]"></div>
        <div class="absolute inset-0 opacity-[0.06] bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:24px_24px]"></div>
    </div>

    <div class="min-h-screen flex flex-col">

        {{-- Navbar --}}
        <div class="sticky top-0 z-50 bg-[#0f172a]/80 backdrop-blur-xl border-b border-white/10">
            @include('layouts.navigation')
        </div>

        {{-- Header --}}
        @isset($header)
            <header class="border-b border-white/10 bg-white/5 backdrop-blur-xl">
                <div class="px-4 sm:px-6 lg:px-10 py-6">
                    <h1 class="text-2xl font-semibold tracking-tight text-white">
                        {{ $header }}
                    </h1>
                    <p class="text-sm text-gray-400 mt-1">
                        Welcome back — here’s what’s happening today.
                    </p>
                </div>
            </header>
        @endisset

        {{-- Main --}}
        <main class="flex-1 w-full px-4 sm:px-6 lg:px-10 py-8">

            <div class="w-full space-y-6">

                {{-- Main content card --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 backdrop-blur-xl shadow-xl p-6 sm:p-8 transition hover:border-white/20">

                    @yield('content')

                </div>

            </div>

        </main>

    </div>

</body>
</html>
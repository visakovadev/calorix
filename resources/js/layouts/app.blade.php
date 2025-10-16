<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Calorix'))</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;700&display=swap" rel="stylesheet">

    {{-- Vite --}}
    @vite(['resources/js/app.js'])

</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-neutral-900 min-h-screen">
<div id="app">
    <nav class="border-b bg-white dark:bg-neutral-900">
        <div class="container mx-auto flex items-center justify-between p-4">
            <a class="font-semibold tracking-tight text-lg text-gray-700 dark:text-neutral-100"
               href="{{ url('/') }}">
                {{ config('app.name', 'Calorix') }}
            </a>
            <div>
                @guest
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}"
                           class="ml-4 text-neutral-700 dark:text-neutral-200 hover:underline">
                            {{ __('Login') }}
                        </a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="ml-4 text-neutral-700 dark:text-neutral-200 hover:underline">
                            {{ __('Register') }}
                        </a>
                    @endif
                @else
                    <span class="text-neutral-600 dark:text-neutral-300">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="ml-4 text-red-600 dark:text-red-400 hover:underline">
                            {{ __('Logout') }}
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>
    <main class="container mx-auto py-8">
        @yield('content')

    </main>
</div>

</body>
</html>

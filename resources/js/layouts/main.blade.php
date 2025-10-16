<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="@if(($appearance ?? 'system') == 'light') dark @endif">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>@yield('title', config('app.name', 'Calorix'))</title>


    @vite(['resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-neutral-900 min-h-screen">

<nav class="border-b bg-white dark:bg-neutral-900">
    <div class="container mx-auto flex items-center justify-between p-4">
        <a class="font-semibold tracking-tight text-lg text-gray-700 dark:text-neutral-100" href="{{ route('dashboard') }}">
            Calorix
        </a>
        <div class="flex gap-3">
            @guest
                <a href="{{ route('login') }}" class="text-neutral-700 dark:text-neutral-200 hover:underline">Login</a>
                <a href="{{ route('register') }}" class="text-neutral-700 dark:text-neutral-200 hover:underline">Register</a>
            @else
                <span class="text-neutral-600 dark:text-neutral-300">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-blue-600 dark:text-red-400 hover:underline">Logout</button>
                </form>
            @endguest
        </div>
    </div>
</nav>

<div class="container mx-auto py-8">
    @yield('content')
    <div id="app"></div>
</div>

</body>
</html>

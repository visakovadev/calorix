<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f3f4f6;
        }
        .container {
            max-width: 800px;
            padding: 2rem;
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h1 {
            color: #6366f1;
            margin-bottom: 1rem;
        }
        p {
            color: #4b5563;
            margin-bottom: 1.5rem;
        }
        .links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }
        .links a {
            color: #6366f1;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border: 1px solid #6366f1;
            border-radius: 0.25rem;
            transition: all 0.2s;
        }
        .links a:hover {
            background-color: #6366f1;
            color: white;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Добро пожаловать в Calorix</h1>

    <div class="links">
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}">Панель управления</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="color: #6366f1; text-decoration: none; padding: 0.5rem 1rem; border: 1px solid #6366f1; border-radius: 0.25rem; background: white; cursor: pointer; transition: all 0.2s;">
                        Выход
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}">Панель управления</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}">Регистрация</a>
                @endif
            @endauth
        @endif
    </div>
</div>
</body>
</html>

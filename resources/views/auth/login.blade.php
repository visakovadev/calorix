@extends('layouts.app')

@section('content')
    <div class="container" style="max-width: 480px; margin: 2rem auto;">
        <h1 style="margin-bottom: 1rem;">Вход в аккаунт</h1>

        @if (session('status'))
            <div class="alert alert-success" role="alert" style="margin-bottom: 1rem;">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert" style="margin-bottom: 1rem;">
                <ul style="margin: 0; padding-left: 1rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="form-group" style="margin-bottom: 1rem;">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       style="display: block; width: 100%; padding: .5rem;"/>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label for="password">Пароль</label>
                <input id="password" type="password" name="password" required
                       style="display: block; width: 100%; padding: .5rem;"/>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label>
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}/>
                    Запомнить меня
                </label>
            </div>

            <div style="display:flex; gap:.5rem; align-items:center;">
                <button type="submit" class="btn btn-primary" style="padding: .5rem 1rem;">Войти</button>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">Забыли пароль?</a>
                @endif
            </div>
        </form>

        <p style="margin-top: 1rem;">
            Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a>
        </p>
    </div>
@endsection
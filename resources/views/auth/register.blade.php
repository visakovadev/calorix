@extends('layouts.app')

@section('content')
    <div class="container" style="max-width: 480px; margin: 2rem auto;">
        <h1 style="margin-bottom: 1rem;">Регистрация</h1>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert" style="margin-bottom: 1rem;">
                <ul style="margin: 0; padding-left: 1rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="form-group" style="margin-bottom: 1rem;">
                <label for="name">Имя</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                       style="display: block; width: 100%; padding: .5rem;"/>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       style="display: block; width: 100%; padding: .5rem;"/>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label for="password">Пароль</label>
                <input id="password" type="password" name="password" required
                       style="display: block; width: 100%; padding: .5rem;"/>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label for="password_confirmation">Подтверждение пароля</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       style="display: block; width: 100%; padding: .5rem;"/>
            </div>

            <button type="submit" class="btn btn-primary" style="padding: .5rem 1rem;">Создать аккаунт</button>
        </form>

        <p style="margin-top: 1rem;">
            Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
        </p>
    </div>
@endsection
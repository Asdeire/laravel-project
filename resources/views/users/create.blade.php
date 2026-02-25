@extends('layouts.app')

@section('content')
    <h1>Створити користувача</h1>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Ім'я:</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Введіть ім'я">
            @error('name') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Введіть email">
            @error('email') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Пароль:</label>
            <input type="password" name="password" placeholder="Мінімум 8 символів">
            @error('password') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn">Зберегти користувача</button>
        <a href="{{ route('users.index') }}" style="margin-left: 15px;">Скасувати</a>
    </form>
@endsection

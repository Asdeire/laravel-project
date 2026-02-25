@extends('layouts.app')

@section('content')
    <h1>Редагувати користувача: {{ $user->name }}</h1>

    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Ім'я:</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}">
            @error('name') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}">
            @error('email') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Новий пароль (залиште пустим, якщо не хочете змінювати):</label>
            <input type="password" name="password" placeholder="Мінімум 8 символів">
            @error('password') <span class="error-message">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn" style="background: #f1c40f; color: #333;">Оновити дані</button>
        <a href="{{ route('users.index') }}" style="margin-left: 15px;">Скасувати</a>
    </form>
@endsection

@extends('layouts.app')

@section('content')
    <h1>Детальна інформація</h1>

    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #ecf0f1; margin-bottom: 25px;">
        <p style="margin-bottom: 10px; font-size: 16px;"><strong>ID:</strong> {{ $user->id }}</p>
        <p style="margin-bottom: 10px; font-size: 16px;"><strong>Ім'я:</strong> {{ $user->name }}</p>
        <p style="margin-bottom: 10px; font-size: 16px;"><strong>Email:</strong> {{ $user->email }}</p>
        <p style="margin-bottom: 10px; font-size: 16px;"><strong>Дата створення:</strong> {{ $user->created_at->format('d.m.Y H:i') }}</p>
        <p style="margin-bottom: 0; font-size: 16px;"><strong>Останнє оновлення:</strong> {{ $user->updated_at->format('d.m.Y H:i') }}</p>
    </div>

    <a href="{{ route('users.index') }}" class="btn" style="background: #95a5a6;">Повернутися до списку</a>
    <a href="{{ route('users.edit', $user) }}" class="btn" style="background: #f1c40f; color: #333; margin-left: 10px;">Редагувати</a>
@endsection

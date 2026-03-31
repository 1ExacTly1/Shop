@extends('layouts.app')

@section('title', 'Регистрация — AuroraWear')

@section('content')
    <div style="max-width:440px;margin:20px auto;">
        <div class="aw-page-header" style="text-align:center;">
            <h1 class="aw-page-title">Регистрация</h1>
            <p class="aw-page-subtitle">Создайте аккаунт, чтобы сохранять заказы и избранное.</p>
        </div>

        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:28px 32px;">
            <form method="POST" action="{{ route('register') }}" style="display:flex;flex-direction:column;gap:16px;">
                @csrf

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;">Ваше имя</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                           placeholder="Как вас зовут?"
                           style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:15px;font-family:inherit;color:#111827;background:#fff;">
                    @error('name')<div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;">E-mail</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="email@example.com"
                           style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:15px;font-family:inherit;color:#111827;background:#fff;">
                    @error('email')<div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;">Пароль</label>
                    <input type="password" name="password" required
                           placeholder="Минимум 8 символов"
                           style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:15px;font-family:inherit;color:#111827;background:#fff;">
                    @error('password')<div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;">Повтор пароля</label>
                    <input type="password" name="password_confirmation" required
                           placeholder="Повторите пароль"
                           style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:15px;font-family:inherit;color:#111827;background:#fff;">
                </div>

                <button type="submit" class="aw-btn-primary" style="padding:12px;font-size:15px;justify-content:center;display:flex;">
                    Зарегистрироваться
                </button>
            </form>

            <div style="text-align:center;margin-top:18px;font-size:14px;color:#6b7280;">
                Уже есть аккаунт?
                <a href="{{ route('login') }}" style="color:#2563eb;font-weight:500;">Войти</a>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Оформление заказа — AuroraWear')

@section('content')
    <div class="aw-page-header">
        <h1 class="aw-page-title">Оформление заказа</h1>
        <p class="aw-page-subtitle">Заполните данные для доставки и проверьте состав заказа.</p>
    </div>

    <form method="POST" action="{{ route('checkout.store') }}"
          style="display:grid;grid-template-columns:minmax(0,1.6fr) 360px;gap:24px;align-items:flex-start;">
        @csrf

        {{-- Contact & delivery --}}
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:24px 26px;">
            <h2 style="font-size:17px;font-weight:700;margin:0 0 20px;color:#111827;">Контактные данные</h2>

            <div style="display:flex;flex-direction:column;gap:16px;">
                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;">Имя *</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required
                           placeholder="Ваше имя"
                           style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;font-family:inherit;color:#111827;background:#fff;">
                    @error('name')<div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;">Телефон *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required
                               placeholder="+7 (___) ___-__-__"
                               style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;font-family:inherit;color:#111827;background:#fff;">
                        @error('phone')<div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;">E-mail</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}"
                               placeholder="email@example.com"
                               style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;font-family:inherit;color:#111827;background:#fff;">
                        @error('email')<div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;">Адрес доставки *</label>
                    <textarea name="address" rows="3" required
                              placeholder="Город, улица, дом, квартира"
                              style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;font-family:inherit;color:#111827;background:#fff;resize:vertical;">{{ old('address') }}</textarea>
                    @error('address')<div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;">Комментарий к заказу</label>
                    <textarea name="comment" rows="3"
                              placeholder="Пожелания по доставке..."
                              style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;font-family:inherit;color:#111827;background:#fff;resize:vertical;">{{ old('comment') }}</textarea>
                    @error('comment')<div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Order summary --}}
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:22px;position:sticky;top:80px;">
            <h2 style="font-size:17px;font-weight:700;margin:0 0 16px;color:#111827;">Ваш заказ</h2>

            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:14px;max-height:280px;overflow-y:auto;">
                @foreach($items as $item)
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;font-size:14px;">
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $item->product->name }}</div>
                        <div style="font-size:12px;color:#9ca3af;margin-top:2px;">
                            {{ $item->quantity }} шт. × {{ number_format($item->product->price, 0, ',', ' ') }} ₽
                            @if($item->size) · {{ $item->size }}@endif
                            @if($item->color) · {{ $item->color }}@endif
                        </div>
                    </div>
                    <div style="font-weight:600;white-space:nowrap;flex-shrink:0;">
                        {{ number_format($item->product->price * $item->quantity, 0, ',', ' ') }} ₽
                    </div>
                </div>
                @endforeach
            </div>

            <div style="border-top:1px solid #e5e7eb;padding-top:12px;margin-bottom:16px;">
                <div style="display:flex;justify-content:space-between;font-size:18px;font-weight:700;">
                    <span>Итого</span>
                    <span>{{ number_format($total, 0, ',', ' ') }} ₽</span>
                </div>
            </div>

            <button type="submit" class="aw-btn-primary"
                    style="width:100%;padding:13px;font-size:15px;display:flex;justify-content:center;">
                Подтвердить заказ
            </button>
            <div style="font-size:11px;color:#9ca3af;text-align:center;margin-top:10px;line-height:1.5;">
                Нажимая кнопку, вы соглашаетесь<br>с условиями обработки персональных данных.
            </div>
        </div>
    </form>
@endsection

@extends('layouts.app')

@section('title', 'Корзина — AuroraWear')

@section('content')
    <div class="aw-page-header">
        <h1 class="aw-page-title">Корзина</h1>
        <p class="aw-page-subtitle">Проверьте товары перед оформлением заказа.</p>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;border:1px solid #bbf7d0;border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:14px;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div style="background:#fee2e2;color:#991b1b;border:1px solid #fecaca;border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:14px;">{{ session('error') }}</div>
    @endif

    @if($items->isEmpty())
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:60px 24px;text-align:center;color:#9ca3af;">
            <div style="font-size:48px;margin-bottom:14px;">🛒</div>
            <div style="font-size:17px;font-weight:500;margin-bottom:8px;">Корзина пуста</div>
            <div style="font-size:14px;margin-bottom:20px;">Добавьте товары из каталога</div>
            <a href="{{ route('catalog.index') }}" class="aw-btn-primary">Перейти в каталог</a>
        </div>
    @else
        <div style="display:grid;grid-template-columns:minmax(0,1.8fr) 320px;gap:22px;align-items:flex-start;">

            {{-- Items --}}
            <div style="display:flex;flex-direction:column;gap:12px;">
                @foreach($items as $item)
                @php $img = optional($item->product->images->first())->path; @endphp
                <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:14px 16px;display:grid;grid-template-columns:80px minmax(0,1fr) auto;gap:14px;align-items:center;">
                    <div style="width:80px;height:80px;border-radius:8px;background:#f3f4f6;background-image:url('{{ $img ? asset('storage/' . $img) : '' }}');background-size:cover;background-position:center;"></div>
                    <div>
                        <div style="font-size:15px;font-weight:600;margin-bottom:4px;">{{ $item->product->name }}</div>
                        <div style="font-size:13px;color:#9ca3af;margin-bottom:6px;">
                            @if($item->size) Размер: <strong>{{ $item->size }}</strong>@endif
                            @if($item->color) &nbsp;·&nbsp; Цвет: <strong>{{ $item->color }}</strong>@endif
                        </div>
                        <div style="font-size:15px;color:#374151;font-weight:600;">
                            {{ number_format($item->product->price, 0, ',', ' ') }} ₽
                            <span style="font-weight:400;color:#9ca3af;font-size:13px;">/ шт.</span>
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;align-items:flex-end;gap:8px;">
                        <form method="POST" action="{{ route('cart.update') }}" style="display:flex;align-items:center;gap:6px;">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="99"
                                   style="width:60px;padding:6px 8px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;text-align:center;background:#fff;color:#111827;">
                            <button type="submit"
                                    style="padding:6px 10px;border:1px solid #d1d5db;border-radius:8px;background:#f9fafb;font-size:13px;cursor:pointer;color:#374151;">
                                ↺
                            </button>
                        </form>
                        <form method="POST" action="{{ route('cart.remove') }}">
                            @csrf @method('DELETE')
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                            <button type="submit"
                                    style="padding:5px 10px;border:1px solid #fecaca;border-radius:8px;background:#fff5f5;font-size:12px;cursor:pointer;color:#dc2626;">
                                Удалить
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Summary --}}
            <div style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:20px 22px;position:sticky;top:80px;">
                <h2 style="font-size:17px;font-weight:700;margin:0 0 16px;">Итого</h2>
                <div style="display:flex;justify-content:space-between;font-size:14px;color:#6b7280;margin-bottom:8px;">
                    <span>Товаров</span>
                    <span>{{ $items->sum('quantity') }} шт.</span>
                </div>
                <div style="border-top:1px solid #e5e7eb;margin:10px 0 14px;"></div>
                <div style="display:flex;justify-content:space-between;font-size:17px;font-weight:700;margin-bottom:18px;">
                    <span>Сумма</span>
                    <span>{{ number_format($total, 0, ',', ' ') }} ₽</span>
                </div>
                <a href="{{ route('checkout.create') }}" class="aw-btn-primary"
                   style="width:100%;display:flex;justify-content:center;padding:13px;font-size:15px;">
                    Оформить заказ
                </a>
                <a href="{{ route('catalog.index') }}"
                   style="display:block;text-align:center;margin-top:12px;font-size:13px;color:#9ca3af;">
                    ← Продолжить покупки
                </a>
            </div>
        </div>
    @endif
@endsection

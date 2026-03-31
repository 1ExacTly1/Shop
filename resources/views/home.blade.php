@extends('layouts.app')

@section('title', 'AuroraWear — интернет-магазин одежды')

@section('content')

    {{-- Hero --}}
    <div style="background:linear-gradient(135deg,#1e40af 0%,#3b82f6 100%);border-radius:16px;padding:48px 48px;margin-bottom:36px;display:flex;justify-content:space-between;align-items:center;gap:24px;flex-wrap:wrap;">
        <div>
            <div style="font-size:13px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:#bfdbfe;margin-bottom:12px;">Новая коллекция</div>
            <h1 style="margin:0 0 14px;font-size:36px;font-weight:800;color:#ffffff;line-height:1.2;">Интернет‑магазин<br>одежды AuroraWear</h1>
            <p style="margin:0 0 24px;font-size:15px;color:#dbeafe;max-width:420px;line-height:1.6;">
                Базовая одежда на каждый день: худи, футболки, брюки и платья.<br>
                Все товары разбиты по категориям и доступны для заказа онлайн.
            </p>
            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <a href="{{ route('catalog.index') }}" style="padding:12px 28px;font-size:15px;background:#fff;color:#1e40af;border-radius:6px;font-weight:600;border:none;">Перейти в каталог</a>
                <a href="{{ route('about') }}"
                   style="padding:12px 22px;font-size:15px;border:2px solid rgba(255,255,255,0.5);border-radius:6px;color:#fff;font-weight:500;">О нас</a>
            </div>
        </div>
        <div style="display:flex;gap:14px;flex-shrink:0;">
            <div style="background:rgba(255,255,255,0.18);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.3);border-radius:12px;padding:16px 20px;color:#fff;min-width:110px;text-align:center;">
                <div style="font-size:28px;font-weight:800;">500+</div>
                <div style="font-size:12px;color:#dbeafe;margin-top:4px;">товаров</div>
            </div>
            <div style="background:rgba(255,255,255,0.18);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.3);border-radius:12px;padding:16px 20px;color:#fff;min-width:110px;text-align:center;">
                <div style="font-size:28px;font-weight:800;">★ 4.9</div>
                <div style="font-size:12px;color:#dbeafe;margin-top:4px;">средняя оценка</div>
            </div>
        </div>
    </div>

    {{-- How to order --}}
    <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px 28px;margin-bottom:36px;display:flex;gap:32px;flex-wrap:wrap;align-items:center;">
        <div style="font-size:15px;font-weight:700;color:#111827;white-space:nowrap;">Как оформить заказ</div>
        @foreach(['1. Выберите товары в каталоге', '2. Добавьте в корзину', '3. Заполните данные доставки', '4. Готово!'] as $step)
        <div style="display:flex;align-items:center;gap:8px;font-size:14px;color:#374151;">
            <span style="width:26px;height:26px;border-radius:999px;background:#dbeafe;color:#1d4ed8;font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;">{{ $loop->iteration }}</span>
            {{ Str::after($step, '. ') }}
        </div>
        @endforeach
    </div>

    {{-- New products --}}
    @if($newProducts->isNotEmpty())
    <div style="margin-bottom:36px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <h2 style="margin:0;font-size:20px;font-weight:700;">Новинки</h2>
            <a href="{{ route('catalog.index', ['sort' => 'new']) }}"
               style="font-size:14px;color:#2563eb;font-weight:500;">Все новинки →</a>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;">
            @foreach($newProducts as $product)
            @php $img = optional($product->images->first())->path; @endphp
            <a href="{{ route('product.show', $product->slug) }}"
               style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;text-decoration:none;color:inherit;display:flex;flex-direction:column;transition:box-shadow .2s;"
               onmouseenter="this.style.boxShadow='0 6px 20px rgba(15,23,42,.1)'"
               onmouseleave="this.style.boxShadow='none'">
                <div style="height:180px;background:#f3f4f6;background-image:url('{{ $img ? asset('storage/' . $img) : '' }}');background-size:cover;background-position:center;"></div>
                <div style="padding:12px 14px;">
                    <div style="font-size:13px;color:#9ca3af;margin-bottom:3px;">{{ optional($product->category)->name }}</div>
                    <div style="font-size:14px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $product->name }}</div>
                    <div style="font-size:15px;font-weight:700;color:#111827;margin-top:5px;">{{ number_format($product->price, 0, ',', ' ') }} ₽</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Popular products --}}
    @if($popularProducts->isNotEmpty())
    <div style="margin-bottom:36px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <h2 style="margin:0;font-size:20px;font-weight:700;">Популярное</h2>
            <a href="{{ route('catalog.index', ['sort' => 'popular']) }}"
               style="font-size:14px;color:#2563eb;font-weight:500;">Топ продажи →</a>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;">
            @foreach($popularProducts as $product)
            @php $img = optional($product->images->first())->path; @endphp
            <a href="{{ route('product.show', $product->slug) }}"
               style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;text-decoration:none;color:inherit;display:flex;flex-direction:column;transition:box-shadow .2s;"
               onmouseenter="this.style.boxShadow='0 6px 20px rgba(15,23,42,.1)'"
               onmouseleave="this.style.boxShadow='none'">
                <div style="height:180px;background:#f3f4f6;background-image:url('{{ $img ? asset('storage/' . $img) : '' }}');background-size:cover;background-position:center;position:relative;">
                    <span style="position:absolute;top:8px;left:8px;background:#2563eb;color:#fff;font-size:11px;font-weight:600;padding:3px 8px;border-radius:999px;">Хит</span>
                </div>
                <div style="padding:12px 14px;">
                    <div style="font-size:13px;color:#9ca3af;margin-bottom:3px;">{{ optional($product->category)->name }}</div>
                    <div style="font-size:14px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $product->name }}</div>
                    <div style="font-size:15px;font-weight:700;color:#111827;margin-top:5px;">{{ number_format($product->price, 0, ',', ' ') }} ₽</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Reviews preview --}}
    @if($reviews->isNotEmpty())
    <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <h2 style="margin:0;font-size:20px;font-weight:700;">Отзывы покупателей</h2>
            <a href="{{ route('reviews') }}" style="font-size:14px;color:#2563eb;font-weight:500;">Все отзывы →</a>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px;">
            @foreach($reviews as $review)
            <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:16px 18px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                    <span style="font-weight:600;font-size:14px;">{{ $review->name }}</span>
                    <span style="color:#f59e0b;font-size:14px;">@for($i=0;$i<$review->rating;$i++)★@endfor</span>
                </div>
                <div style="font-size:13px;color:#6b7280;line-height:1.5;overflow:hidden;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;">{{ $review->text }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

@endsection

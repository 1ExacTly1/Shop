@extends('layouts.app')

@section('title', $product->name . ' — AuroraWear')

@section('content')
    {{-- Breadcrumb --}}
    <div style="font-size:13px;color:#9ca3af;margin-bottom:20px;">
        <a href="{{ route('home') }}" style="color:#9ca3af;">Главная</a>
        <span style="margin:0 6px;">/</span>
        <a href="{{ route('catalog.index') }}" style="color:#9ca3af;">Каталог</a>
        @if($product->category)
        <span style="margin:0 6px;">/</span>
        <a href="{{ route('catalog.category', $product->category->slug) }}" style="color:#9ca3af;">{{ $product->category->name }}</a>
        @endif
        <span style="margin:0 6px;">/</span>
        <span style="color:#374151;">{{ $product->name }}</span>
    </div>

    <div style="display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,1fr);gap:32px;">

        {{-- Gallery --}}
        <div>
            @php $images = $product->images->sortBy('sort_order'); @endphp
            @if($images->isNotEmpty())
                {{-- Main image --}}
                <div id="main-img"
                     style="border-radius:14px;overflow:hidden;background:#f3f4f6;height:460px;background-size:cover;background-position:center;background-image:url('{{ asset('storage/' . $images->first()->path) }}');border:1px solid #e5e7eb;">
                </div>
                {{-- Thumbnails --}}
                @if($images->count() > 1)
                <div style="display:flex;gap:8px;margin-top:10px;overflow-x:auto;">
                    @foreach($images as $img)
                    <div onclick="document.getElementById('main-img').style.backgroundImage='url({{ asset('storage/' . $img->path) }})'"
                         style="flex-shrink:0;width:72px;height:72px;border-radius:8px;background:#f3f4f6;background-image:url('{{ asset('storage/' . $img->path) }}');background-size:cover;background-position:center;cursor:pointer;border:2px solid #e5e7eb;transition:border-color .15s;"
                         onmouseenter="this.style.borderColor='#2563eb'"
                         onmouseleave="this.style.borderColor='#e5e7eb'">
                    </div>
                    @endforeach
                </div>
                @endif
            @else
                <div style="border-radius:14px;height:460px;background:#f3f4f6;border:1px solid #e5e7eb;display:flex;align-items:center;justify-content:center;color:#d1d5db;font-size:60px;">
                    👕
                </div>
            @endif
        </div>

        {{-- Info --}}
        <div>
            <div style="font-size:13px;color:#9ca3af;margin-bottom:6px;">{{ optional($product->category)->name }}</div>
            <h1 style="margin:0 0 10px;font-size:26px;font-weight:700;line-height:1.3;">{{ $product->name }}</h1>
            <div style="font-size:30px;font-weight:800;color:#111827;margin-bottom:20px;">
                {{ number_format($product->price, 0, ',', ' ') }} ₽
            </div>

            <form method="POST" action="{{ route('cart.add') }}" style="display:flex;flex-direction:column;gap:16px;">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                @if($product->sizes)
                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Размер</label>
                    <select name="size"
                            style="padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;background:#fff;color:#111827;min-width:180px;">
                        @foreach($product->sizes as $size)
                            <option value="{{ $size }}">{{ $size }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                @if($product->colors)
                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Цвет</label>
                    <select name="color"
                            style="padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;background:#fff;color:#111827;min-width:180px;">
                        @foreach($product->colors as $color)
                            <option value="{{ $color }}">{{ $color }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div style="display:flex;gap:10px;align-items:center;margin-top:4px;">
                    <button type="submit" class="aw-btn-primary" style="padding:12px 28px;font-size:15px;">
                        В корзину
                    </button>
                    <button type="button"
                            onclick="document.getElementById('fav-form').submit()"
                            style="width:46px;height:46px;border-radius:999px;border:1px solid #d1d5db;background:#fff;font-size:20px;cursor:pointer;display:flex;align-items:center;justify-content:center;"
                            title="Добавить в избранное">♡</button>
                </div>
            </form>

            <form id="fav-form" method="POST" action="{{ route('favorites.toggle') }}" style="display:none;">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
            </form>

            @if($product->description)
            <div style="margin-top:24px;padding-top:20px;border-top:1px solid #e5e7eb;">
                <h2 style="font-size:15px;font-weight:700;margin:0 0 10px;color:#111827;">Описание</h2>
                <p style="font-size:14px;color:#6b7280;line-height:1.7;margin:0;">{{ $product->description }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Related products --}}
    @if($related->isNotEmpty())
    <div style="margin-top:40px;">
        <h2 style="font-size:20px;font-weight:700;margin:0 0 18px;">Похожие модели</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:18px;">
            @include('catalog._cards', ['products' => $related])
        </div>
    </div>
    @endif
@endsection

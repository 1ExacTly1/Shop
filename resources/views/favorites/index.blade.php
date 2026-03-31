@extends('layouts.app')

@section('title', 'Избранное — AuroraWear')

@section('content')
    <div class="aw-page-header">
        <h1 class="aw-page-title">Избранное</h1>
        <p class="aw-page-subtitle">Товары, к которым вы хотите вернуться.</p>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;border:1px solid #bbf7d0;border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:14px;">{{ session('success') }}</div>
    @endif

    @if($favorites->isEmpty())
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:60px 24px;text-align:center;color:#9ca3af;">
            <div style="font-size:48px;margin-bottom:14px;">♡</div>
            <div style="font-size:17px;font-weight:500;margin-bottom:8px;">Список избранного пуст</div>
            <div style="font-size:14px;margin-bottom:20px;">Добавьте понравившиеся товары, нажав ♡ на карточке.</div>
            <a href="{{ route('catalog.index') }}" class="aw-btn-primary">Перейти в каталог</a>
        </div>
    @else
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px;">
            @foreach($favorites as $fav)
                @if($fav->product)
                    @include('catalog._cards', ['products' => collect([$fav->product])])
                @endif
            @endforeach
        </div>
    @endif
@endsection

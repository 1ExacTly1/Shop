@extends('layouts.app')

@section('title', 'Каталог — AuroraWear')

@section('content')
    <div class="aw-page-header">
        <h1 class="aw-page-title">Каталог</h1>
        <p class="aw-page-subtitle">Выберите вещи для капсульного гардероба AuroraWear.</p>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('catalog.index') }}"
          style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:18px 22px;margin-bottom:26px;display:flex;flex-wrap:wrap;align-items:flex-end;gap:18px;">
        <div style="display:flex;flex-direction:column;gap:6px;">
            <label style="font-size:13px;font-weight:600;color:#374151;">Категория</label>
            <select name="category"
                    style="padding:9px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;background:#fff;color:#111827;min-width:160px;">
                <option value="">Все</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div style="display:flex;flex-direction:column;gap:6px;">
            <label style="font-size:13px;font-weight:600;color:#374151;">Цена от</label>
            <input type="number" name="price_min" value="{{ request('price_min') }}" placeholder="0"
                   style="padding:9px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;width:120px;background:#fff;color:#111827;">
        </div>

        <div style="display:flex;flex-direction:column;gap:6px;">
            <label style="font-size:13px;font-weight:600;color:#374151;">Цена до</label>
            <input type="number" name="price_max" value="{{ request('price_max') }}" placeholder="999999"
                   style="padding:9px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;width:120px;background:#fff;color:#111827;">
        </div>

        <div style="display:flex;flex-direction:column;gap:6px;">
            <label style="font-size:13px;font-weight:600;color:#374151;">Сортировка</label>
            <select name="sort"
                    style="padding:9px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;background:#fff;color:#111827;min-width:200px;">
                <option value="new"        @selected($sort === 'new')>Сначала новые</option>
                <option value="popular"    @selected($sort === 'popular')>По популярности</option>
                <option value="price_asc"  @selected($sort === 'price_asc')>Цена: по возрастанию</option>
                <option value="price_desc" @selected($sort === 'price_desc')>Цена: по убыванию</option>
            </select>
        </div>

        <div style="display:flex;gap:10px;align-items:flex-end;margin-left:auto;">
            <button type="submit" class="aw-btn-primary" style="padding:9px 22px;font-size:14px;">Применить</button>
            <a href="{{ route('catalog.index') }}"
               style="padding:9px 16px;font-size:14px;color:#6b7280;border:1px solid #d1d5db;border-radius:6px;background:#fff;">Сбросить</a>
        </div>
    </form>

    @if($products->isEmpty())
        <div style="text-align:center;padding:60px 0;color:#9ca3af;">
            <div style="font-size:48px;margin-bottom:12px;">🔍</div>
            <div style="font-size:17px;font-weight:500;margin-bottom:6px;">Ничего не найдено</div>
            <div style="font-size:14px;">Попробуйте изменить параметры фильтра.</div>
        </div>
    @else
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px;margin-bottom:28px;">
            @include('catalog._cards', ['products' => $products])
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
            <div style="font-size:14px;color:#6b7280;">
                Показано {{ $products->firstItem() }}–{{ $products->lastItem() }} из {{ $products->total() }} товаров
            </div>
            <div>
                {{ $products->onEachSide(1)->links() }}
            </div>
        </div>
    @endif
@endsection

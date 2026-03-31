@extends('admin.layouts.app')

@section('title', 'Товары')
@section('page-title', 'Товары')

@section('content')
<div style="display:flex;justify-content:flex-end;margin-bottom:14px;">
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Добавить товар</a>
</div>

<div class="adm-panel">
    <div class="adm-panel-head">
        <span>Все товары ({{ $products->total() }})</span>
    </div>
    <table class="adm-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Фото</th>
                <th>Название</th>
                <th>Категория</th>
                <th>Цена</th>
                <th>Флаги</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td style="color:#9ca3af;">{{ $product->id }}</td>
                <td>
                    @if($product->images->isNotEmpty())
                        <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                             alt="{{ $product->name }}"
                             style="width:44px;height:44px;object-fit:cover;border-radius:4px;border:1px solid #e5e7eb;">
                    @else
                        <div style="width:44px;height:44px;background:#f3f4f6;border-radius:4px;border:1px solid #e5e7eb;display:flex;align-items:center;justify-content:center;font-size:18px;color:#d1d5db;">?</div>
                    @endif
                </td>
                <td>
                    <strong>{{ $product->name }}</strong>
                    <div style="font-size:11px;color:#9ca3af;">/product/{{ $product->slug }}</div>
                </td>
                <td>{{ optional($product->category)->name ?? '—' }}</td>
                <td>{{ number_format($product->price, 0, ',', ' ') }} ₽</td>
                <td>
                    @if($product->is_popular)
                        <span class="badge badge-blue" style="margin-bottom:2px;">Популярный</span>
                    @endif
                </td>
                <td>
                    @if($product->is_active)
                        <span class="badge badge-green">Активен</span>
                    @else
                        <span class="badge badge-gray">Скрыт</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-secondary">Изменить</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                              onsubmit="return confirm('Удалить товар «{{ addslashes($product->name) }}»?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;color:#9ca3af;padding:20px;">Нет товаров</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($products->hasPages())
    <div class="adm-pagination">
        @foreach($products->links()->elements as $element)
            @if(is_string($element))
                <span class="disabled">{{ $element }}</span>
            @elseif(is_array($element))
                @foreach($element as $page => $url)
                    @if($page == $products->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach
    </div>
    @endif
</div>
@endsection

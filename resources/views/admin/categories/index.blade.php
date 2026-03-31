@extends('admin.layouts.app')

@section('title', 'Категории')
@section('page-title', 'Категории')

@section('content')
<div style="display:flex;justify-content:flex-end;margin-bottom:14px;">
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Добавить категорию</a>
</div>

<div class="adm-panel">
    <div class="adm-panel-head">
        <span>Все категории ({{ $categories->total() }})</span>
    </div>
    <table class="adm-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Slug</th>
                <th>Статус</th>
                <th>Товаров</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td style="color:#9ca3af;">{{ $category->id }}</td>
                <td><strong>{{ $category->name }}</strong></td>
                <td><code style="font-size:12px;color:#6b7280;">/category/{{ $category->slug }}</code></td>
                <td>
                    @if($category->is_active)
                        <span class="badge badge-green">Активна</span>
                    @else
                        <span class="badge badge-gray">Скрыта</span>
                    @endif
                </td>
                <td>{{ $category->products_count ?? $category->products()->count() }}</td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-secondary">Изменить</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                              onsubmit="return confirm('Удалить категорию «{{ addslashes($category->name) }}»?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;color:#9ca3af;padding:20px;">Нет категорий</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($categories->hasPages())
    <div class="adm-pagination">
        @foreach($categories->links()->elements as $element)
            @if(is_string($element))
                <span class="disabled">{{ $element }}</span>
            @elseif(is_array($element))
                @foreach($element as $page => $url)
                    @if($page == $categories->currentPage())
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

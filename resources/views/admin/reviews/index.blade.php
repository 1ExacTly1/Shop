@extends('admin.layouts.app')

@section('title', 'Отзывы')
@section('page-title', 'Отзывы')

@section('content')
<div class="adm-panel">
    <div class="adm-panel-head">
        <span>Все отзывы ({{ $reviews->total() }})</span>
    </div>
    <table class="adm-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Дата</th>
                <th>Автор</th>
                <th>Рейтинг</th>
                <th>Текст</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reviews as $review)
            <tr>
                <td style="color:#9ca3af;">{{ $review->id }}</td>
                <td style="white-space:nowrap;">{{ $review->created_at->format('d.m.Y') }}</td>
                <td>
                    <strong>{{ $review->name }}</strong>
                    @if($review->email)
                        <div style="font-size:11px;color:#9ca3af;">{{ $review->email }}</div>
                    @endif
                </td>
                <td>
                    <span style="color:#f59e0b;letter-spacing:1px;">
                        @for($i = 1; $i <= 5; $i++){{ $i <= $review->rating ? '★' : '☆' }}@endfor
                    </span>
                    <span style="font-size:11px;color:#9ca3af;">({{ $review->rating }})</span>
                </td>
                <td style="max-width:260px;">
                    <div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $review->text }}</div>
                </td>
                <td>
                    @if($review->is_active)
                        <span class="badge badge-green">Опубликован</span>
                    @else
                        <span class="badge badge-gray">Скрыт</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:6px;flex-wrap:nowrap;">
                        {{-- Toggle active --}}
                        <form method="POST" action="{{ route('admin.reviews.update', $review) }}">
                            @csrf @method('PUT')
                            <input type="hidden" name="is_active" value="{{ $review->is_active ? '0' : '1' }}">
                            <button type="submit" class="btn btn-sm {{ $review->is_active ? 'btn-secondary' : 'btn-success' }}">
                                {{ $review->is_active ? 'Скрыть' : 'Опубликовать' }}
                            </button>
                        </form>
                        {{-- Delete --}}
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                              onsubmit="return confirm('Удалить отзыв?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:#9ca3af;padding:20px;">Нет отзывов</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($reviews->hasPages())
    <div class="adm-pagination">
        @foreach($reviews->links()->elements as $element)
            @if(is_string($element))
                <span class="disabled">{{ $element }}</span>
            @elseif(is_array($element))
                @foreach($element as $page => $url)
                    @if($page == $reviews->currentPage())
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

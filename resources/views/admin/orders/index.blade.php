@extends('admin.layouts.app')

@section('title', 'Заказы')
@section('page-title', 'Заказы')

@section('content')
@php
    $statusLabels = [
        'new'        => ['label' => 'Новый',       'class' => 'badge-blue'],
        'processing' => ['label' => 'В обработке', 'class' => 'badge-yellow'],
        'shipped'    => ['label' => 'Отправлен',   'class' => 'badge-green'],
        'completed'  => ['label' => 'Завершён',    'class' => 'badge-gray'],
    ];
@endphp

<div class="adm-panel">
    <div class="adm-panel-head">
        <span>Все заказы ({{ $orders->total() }})</span>
    </div>
    <table class="adm-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Дата</th>
                <th>Клиент</th>
                <th>Телефон</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            @php
                $s = $statusLabels[$order->status] ?? ['label' => $order->status, 'class' => 'badge-gray'];
            @endphp
            <tr>
                <td style="color:#9ca3af;">{{ $order->id }}</td>
                <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                <td>
                    <strong>{{ $order->name }}</strong>
                    @if($order->email)
                        <div style="font-size:11px;color:#9ca3af;">{{ $order->email }}</div>
                    @endif
                </td>
                <td>{{ $order->phone }}</td>
                <td>{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</td>
                <td><span class="badge {{ $s['class'] }}">{{ $s['label'] }}</span></td>
                <td>
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-secondary">Открыть</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:#9ca3af;padding:20px;">Нет заказов</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($orders->hasPages())
    <div class="adm-pagination">
        @foreach($orders->links()->elements as $element)
            @if(is_string($element))
                <span class="disabled">{{ $element }}</span>
            @elseif(is_array($element))
                @foreach($element as $page => $url)
                    @if($page == $orders->currentPage())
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

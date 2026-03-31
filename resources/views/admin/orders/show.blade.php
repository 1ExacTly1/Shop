@extends('admin.layouts.app')

@section('title', 'Заказ #' . $order->id)
@section('page-title', 'Заказ #' . $order->id)

@section('content')
@php
    $statusLabels = [
        'new'        => ['label' => 'Новый',       'class' => 'badge-blue'],
        'processing' => ['label' => 'В обработке', 'class' => 'badge-yellow'],
        'shipped'    => ['label' => 'Отправлен',   'class' => 'badge-green'],
        'completed'  => ['label' => 'Завершён',    'class' => 'badge-gray'],
    ];
    $s = $statusLabels[$order->status] ?? ['label' => $order->status, 'class' => 'badge-gray'];
@endphp

<div style="margin-bottom:12px;">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">← Назад к заказам</a>
</div>

<div style="display:grid;grid-template-columns:1fr 360px;gap:16px;align-items:start;">

    {{-- Left: order details --}}
    <div>
        {{-- Customer info --}}
        <div class="adm-panel" style="margin-bottom:16px;">
            <div class="adm-panel-head">Информация о клиенте</div>
            <div style="padding:16px;display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:13px;">
                <div>
                    <div style="color:#6b7280;margin-bottom:2px;">Имя</div>
                    <strong>{{ $order->name }}</strong>
                </div>
                <div>
                    <div style="color:#6b7280;margin-bottom:2px;">Телефон</div>
                    <strong>{{ $order->phone }}</strong>
                </div>
                @if($order->email)
                <div>
                    <div style="color:#6b7280;margin-bottom:2px;">Email</div>
                    <strong>{{ $order->email }}</strong>
                </div>
                @endif
                <div>
                    <div style="color:#6b7280;margin-bottom:2px;">Дата заказа</div>
                    <strong>{{ $order->created_at->format('d.m.Y H:i') }}</strong>
                </div>
                <div style="grid-column:1/-1;">
                    <div style="color:#6b7280;margin-bottom:2px;">Адрес доставки</div>
                    <strong>{{ $order->address }}</strong>
                </div>
                @if($order->comment)
                <div style="grid-column:1/-1;">
                    <div style="color:#6b7280;margin-bottom:2px;">Комментарий клиента</div>
                    <div>{{ $order->comment }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Order items --}}
        <div class="adm-panel">
            <div class="adm-panel-head">Состав заказа</div>
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Размер</th>
                        <th>Цвет</th>
                        <th>Цена</th>
                        <th>Кол-во</th>
                        <th>Итого</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>{{ optional($item->product)->name ?? 'Товар удалён' }}</td>
                        <td>{{ $item->size ?: '—' }}</td>
                        <td>{{ $item->color ?: '—' }}</td>
                        <td>{{ number_format($item->price, 0, ',', ' ') }} ₽</td>
                        <td>{{ $item->quantity }}</td>
                        <td><strong>{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} ₽</strong></td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" style="text-align:right;font-weight:600;padding:10px 12px;">Итого:</td>
                        <td style="font-weight:700;font-size:15px;">{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- Right: status update --}}
    <div>
        <div class="adm-panel">
            <div class="adm-panel-head">Управление заказом</div>
            <div style="padding:16px;">
                <div style="margin-bottom:12px;font-size:13px;">
                    <div style="color:#6b7280;margin-bottom:4px;">Текущий статус</div>
                    <span class="badge {{ $s['class'] }}" style="font-size:13px;padding:4px 10px;">{{ $s['label'] }}</span>
                </div>

                <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                    @csrf @method('PUT')

                    <div class="adm-form-row">
                        <label for="status">Изменить статус</label>
                        <select id="status" name="status">
                            <option value="new"        {{ $order->status === 'new'        ? 'selected' : '' }}>Новый</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>В обработке</option>
                            <option value="shipped"    {{ $order->status === 'shipped'    ? 'selected' : '' }}>Отправлен</option>
                            <option value="completed"  {{ $order->status === 'completed'  ? 'selected' : '' }}>Завершён</option>
                        </select>
                        @error('status') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <div class="adm-form-row">
                        <label for="manager_comment">Комментарий менеджера</label>
                        <textarea id="manager_comment" name="manager_comment" rows="4"
                                  placeholder="Внутренний комментарий...">{{ old('manager_comment', $order->manager_comment) }}</textarea>
                        @error('manager_comment') <div class="err">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;">Сохранить</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('admin.layouts.app')

@section('title', $category->exists ? 'Редактировать категорию' : 'Новая категория')
@section('page-title', $category->exists ? 'Редактировать категорию' : 'Новая категория')

@section('content')
<div style="margin-bottom:12px;">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">← Назад к списку</a>
</div>

<div class="adm-panel" style="max-width:600px;">
    <div class="adm-panel-head">
        {{ $category->exists ? 'Редактирование: ' . $category->name : 'Создание категории' }}
    </div>
    <div style="padding:20px;">
        <form method="POST"
              action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
              class="adm-form">
            @csrf
            @if($category->exists)
                @method('PUT')
            @endif

            <div class="adm-form-row">
                <label for="name">Название *</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $category->name) }}"
                       placeholder="Например: Женская одежда" required>
                @error('name') <div class="err">{{ $message }}</div> @enderror
            </div>


<div class="adm-form-row">
                <div class="adm-checkbox-row">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                           {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active" style="margin:0;font-weight:400;">Активна (отображается на сайте)</label>
                </div>
            </div>

            <div class="adm-form-actions">
                <button type="submit" class="btn btn-primary">
                    {{ $category->exists ? 'Сохранить изменения' : 'Создать категорию' }}
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>
@endsection

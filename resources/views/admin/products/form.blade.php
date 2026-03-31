@extends('admin.layouts.app')

@section('title', $product->exists ? 'Редактировать товар' : 'Новый товар')
@section('page-title', $product->exists ? 'Редактировать товар' : 'Новый товар')

@section('content')
<div style="margin-bottom:12px;">
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">← Назад к списку</a>
</div>

<div class="adm-panel" style="max-width:700px;">
    <div class="adm-panel-head">
        {{ $product->exists ? 'Редактирование: ' . $product->name : 'Создание товара' }}
    </div>
    <div style="padding:20px;">
        <form method="POST"
              action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
              enctype="multipart/form-data"
              class="adm-form" style="max-width:100%;">
            @csrf
            @if($product->exists)
                @method('PUT')
            @endif

            {{-- Name --}}
            <div class="adm-form-row">
                <label for="name">Название *</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $product->name) }}"
                       placeholder="Например: Платье летнее" required>
                @error('name') <div class="err">{{ $message }}</div> @enderror
            </div>


{{-- Category --}}
            <div class="adm-form-row">
                <label for="category_id">Категория *</label>
                <select id="category_id" name="category_id" required>
                    <option value="">— Выберите категорию —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <div class="err">{{ $message }}</div> @enderror
            </div>

            {{-- Price --}}
            <div class="adm-form-row">
                <label for="price">Цена (₽) *</label>
                <input type="number" id="price" name="price" step="0.01" min="0"
                       value="{{ old('price', $product->price) }}"
                       placeholder="1990" required>
                @error('price') <div class="err">{{ $message }}</div> @enderror
            </div>

            {{-- Description --}}
            <div class="adm-form-row">
                <label for="description">Описание</label>
                <textarea id="description" name="description" rows="4"
                          placeholder="Краткое описание товара...">{{ old('description', $product->description) }}</textarea>
                @error('description') <div class="err">{{ $message }}</div> @enderror
            </div>

            {{-- Sizes --}}
            <div class="adm-form-row">
                <label for="sizes">Размеры</label>
                <input type="text" id="sizes" name="sizes"
                       value="{{ old('sizes', $product->exists && $product->sizes ? implode(', ', $product->sizes) : '') }}"
                       placeholder="XS, S, M, L, XL">
                <div class="hint">Перечислите через запятую.</div>
                @error('sizes') <div class="err">{{ $message }}</div> @enderror
            </div>

            {{-- Colors --}}
            <div class="adm-form-row">
                <label for="colors">Цвета</label>
                <input type="text" id="colors" name="colors"
                       value="{{ old('colors', $product->exists && $product->colors ? implode(', ', $product->colors) : '') }}"
                       placeholder="Чёрный, Белый, Синий">
                <div class="hint">Перечислите через запятую.</div>
                @error('colors') <div class="err">{{ $message }}</div> @enderror
            </div>

            {{-- Flags --}}
            <div class="adm-form-row">
                <div class="adm-checkbox-row" style="margin-bottom:8px;">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                           {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active" style="margin:0;font-weight:400;">Активен (отображается в каталоге)</label>
                </div>
                <div class="adm-checkbox-row">
                    <input type="checkbox" id="is_popular" name="is_popular" value="1"
                           {{ old('is_popular', $product->is_popular ?? false) ? 'checked' : '' }}>
                    <label for="is_popular" style="margin:0;font-weight:400;">Популярный (выводится на главной)</label>
                </div>
            </div>

            {{-- Images --}}
            <div class="adm-form-row">
                <label>Фотографии</label>
                <input type="file" name="images[]" id="images" multiple accept="image/*">
                <div class="hint">JPG, PNG, WebP. Макс. 4 МБ на файл. Можно выбрать несколько.</div>
                @error('images') <div class="err">{{ $message }}</div> @enderror
                @error('images.*') <div class="err">{{ $message }}</div> @enderror
            </div>

            {{-- Existing images --}}
            @if($product->exists && $product->images->isNotEmpty())
            <div class="adm-form-row">
                <label>Текущие фотографии</label>
                <div class="adm-img-preview">
                    @foreach($product->images->sortBy('sort_order') as $img)
                    <div style="position:relative;">
                        <img src="{{ asset('storage/' . $img->path) }}" alt="">
                        <label style="position:absolute;top:2px;right:2px;background:rgba(0,0,0,.55);border-radius:3px;padding:2px 4px;cursor:pointer;display:flex;align-items:center;">
                            <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" style="width:12px;height:12px;margin:0;">
                        </label>
                    </div>
                    @endforeach
                </div>
                <div class="hint">Отметьте галочкой фотографии для удаления.</div>
            </div>
            @endif

            <div class="adm-form-actions">
                <button type="submit" class="btn btn-primary">
                    {{ $product->exists ? 'Сохранить изменения' : 'Создать товар' }}
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>
@endsection

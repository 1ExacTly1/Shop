@extends('layouts.app')

@section('title', 'Отзывы — AuroraWear')

@section('content')
    <div class="aw-page-header">
        <h1 class="aw-page-title">Отзывы клиентов</h1>
        <p class="aw-page-subtitle">Мнения людей, которые уже собрали свой образ AuroraWear.</p>
    </div>

    <div style="display:grid;grid-template-columns:minmax(0,1.6fr) 400px;gap:28px;align-items:flex-start;">

        {{-- Reviews list --}}
        <div style="display:flex;flex-direction:column;gap:14px;">
            @forelse($reviews as $review)
                <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:16px 20px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                        <span style="font-weight:600;font-size:15px;color:#111827;">{{ $review->name }}</span>
                        <span style="color:#f59e0b;font-size:16px;letter-spacing:2px;">
                            @for($i = 1; $i <= 5; $i++){{ $i <= $review->rating ? '★' : '☆' }}@endfor
                        </span>
                    </div>
                    <div style="font-size:14px;color:#374151;line-height:1.6;">{{ $review->text }}</div>
                    <div style="font-size:12px;color:#9ca3af;margin-top:8px;">{{ $review->created_at->format('d.m.Y') }}</div>
                </div>
            @empty
                <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:40px 24px;text-align:center;color:#9ca3af;">
                    <div style="font-size:36px;margin-bottom:10px;">💬</div>
                    <div style="font-size:15px;">Отзывов пока нет. Будьте первым!</div>
                </div>
            @endforelse

            @if($reviews->hasPages())
                <div style="margin-top:6px;">{{ $reviews->links() }}</div>
            @endif
        </div>

        {{-- Review form --}}
        <div style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:24px 26px;position:sticky;top:80px;">
            <h2 style="font-size:18px;font-weight:700;margin:0 0 18px;color:#111827;">Оставить отзыв</h2>

            @if(session('success'))
                <div style="background:#dcfce7;color:#166534;border:1px solid #bbf7d0;border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:14px;">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('reviews.store') }}"
                  style="display:flex;flex-direction:column;gap:16px;">
                @csrf

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;">Ваше имя *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Например: Анна"
                           style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;font-family:inherit;color:#111827;background:#fff;">
                    @error('name')<div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;">E-mail</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="email@example.com"
                           style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;font-family:inherit;color:#111827;background:#fff;">
                    @error('email')<div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;">Оценка *</label>
                    <select name="rating" required
                            style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;font-family:inherit;color:#111827;background:#fff;">
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected(old('rating', 5) == $i)>{{ $i }} ★ — {{ ['', 'Очень плохо', 'Плохо', 'Нормально', 'Хорошо', 'Отлично'][$i] }}</option>
                        @endfor
                    </select>
                    @error('rating')<div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px;">Текст отзыва *</label>
                    <textarea name="text" rows="5" required
                              placeholder="Расскажите о вашем опыте покупки..."
                              style="width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;font-family:inherit;color:#111827;background:#fff;resize:vertical;">{{ old('text') }}</textarea>
                    @error('text')<div style="color:#dc2626;font-size:12px;margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="aw-btn-primary" style="width:100%;padding:12px;font-size:15px;">
                    Отправить отзыв
                </button>
            </form>
        </div>
    </div>
@endsection

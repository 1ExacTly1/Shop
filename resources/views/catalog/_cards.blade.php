@foreach($products as $product)
    <a href="{{ route('product.show', $product->slug) }}"
       style="text-decoration:none;color:inherit;border-radius:14px;overflow:hidden;border:1px solid #e5e7eb;background:#fff;display:flex;flex-direction:column;transition:box-shadow .2s,transform .2s;"
       onmouseenter="this.style.boxShadow='0 8px 24px rgba(15,23,42,.1)';this.style.transform='translateY(-2px)'"
       onmouseleave="this.style.boxShadow='none';this.style.transform='none'">
        @php $img = optional($product->images->first())->path; @endphp
        <div style="height:260px;background:#f3f4f6;background-image:url('{{ $img ? asset('storage/' . $img) : '' }}');background-size:cover;background-position:center;position:relative;">
            @if($product->is_popular)
                <span style="position:absolute;top:10px;left:10px;background:#2563eb;color:#fff;font-size:11px;font-weight:600;padding:3px 10px;border-radius:999px;">Хит</span>
            @endif
        </div>
        <div style="padding:14px 16px 16px;flex:1;display:flex;flex-direction:column;">
            <div style="font-size:13px;color:#9ca3af;margin-bottom:4px;">{{ optional($product->category)->name }}</div>
            <div style="font-size:15px;font-weight:600;margin-bottom:8px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $product->name }}</div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:auto;">
                <div style="font-size:17px;font-weight:700;color:#111827;">{{ number_format($product->price, 0, ',', ' ') }} ₽</div>
                <form method="POST" action="{{ route('cart.add') }}" onclick="event.stopPropagation()">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit"
                            style="width:34px;height:34px;border-radius:999px;border:1px solid #d1d5db;background:#fff;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#374151;"
                            title="Добавить в корзину">+</button>
                </form>
            </div>
        </div>
    </a>
@endforeach

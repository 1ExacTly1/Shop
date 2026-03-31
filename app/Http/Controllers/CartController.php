<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected function currentSessionId(): string
    {
        return session()->getId();
    }

    public function index()
    {
        $items = CartItem::with('product.images')
            ->where(function ($q) {
                $q->when(auth()->check(), fn ($q2) => $q2->where('user_id', auth()->id()))
                  ->orWhere('session_id', $this->currentSessionId());
            })
            ->get();

        $total = $items->sum(fn (CartItem $item) => $item->product->price * $item->quantity);

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
            'size' => ['nullable', 'string', 'max:50'],
            'color' => ['nullable', 'string', 'max:50'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $qty = $validated['quantity'] ?? 1;

        $cartItem = CartItem::firstOrNew([
            'user_id' => auth()->id(),
            'session_id' => auth()->check() ? null : $this->currentSessionId(),
            'product_id' => $product->id,
            'size' => $validated['size'] ?? null,
            'color' => $validated['color'] ?? null,
        ]);

        $cartItem->quantity = ($cartItem->quantity ?? 0) + $qty;
        $cartItem->save();

        return redirect()->route('cart.index')->with('success', 'Товар добавлен в корзину.');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'integer', 'exists:cart_items,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $item = CartItem::findOrFail($validated['item_id']);

        $item->update(['quantity' => $validated['quantity']]);

        return redirect()->route('cart.index');
    }

    public function remove(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'integer', 'exists:cart_items,id'],
        ]);

        CartItem::where('id', $validated['item_id'])->delete();

        return redirect()->route('cart.index');
    }
}




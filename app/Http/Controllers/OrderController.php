<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    protected function currentSessionId(): string
    {
        return session()->getId();
    }

    public function create()
    {
        $items = CartItem::with('product')
            ->where(function ($q) {
                $q->when(auth()->check(), fn ($q2) => $q2->where('user_id', auth()->id()))
                  ->orWhere('session_id', $this->currentSessionId());
            })
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста.');
        }

        $total = $items->sum(fn (CartItem $item) => $item->product->price * $item->quantity);

        return view('checkout.create', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $items = CartItem::with('product')
            ->where(function ($q) {
                $q->when(auth()->check(), fn ($q2) => $q2->where('user_id', auth()->id()))
                  ->orWhere('session_id', $this->currentSessionId());
            })
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Корзина пуста.');
        }

        $total = $items->sum(fn (CartItem $item) => $item->product->price * $item->quantity);

        DB::transaction(function () use ($validated, $items, $total) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'],
                'comment' => $validated['comment'] ?? null,
                'total_amount' => $total,
                'status' => Order::STATUS_NEW,
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'size' => $item->size,
                    'color' => $item->color,
                ]);
            }

            CartItem::whereIn('id', $items->pluck('id'))->delete();
        });

        return redirect()->route('home')->with('success', 'Заказ успешно оформлен! Мы свяжемся с вами в ближайшее время.');
    }
}




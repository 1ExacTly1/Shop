<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    protected function currentSessionId(): string
    {
        return session()->getId();
    }

    public function index()
    {
        $favorites = Favorite::with('product.images')
            ->where(function ($q) {
                $q->when(auth()->check(), fn ($q2) => $q2->where('user_id', auth()->id()))
                  ->orWhere('session_id', $this->currentSessionId());
            })
            ->get();

        return view('favorites.index', compact('favorites'));
    }

    public function toggle(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $product = Product::findOrFail($validated['product_id']);

        $attributes = [
            'user_id' => auth()->id(),
            'session_id' => auth()->check() ? null : $this->currentSessionId(),
            'product_id' => $product->id,
        ];

        $existing = Favorite::where($attributes)->first();

        if ($existing) {
            $existing->delete();
            $message = 'Товар удален из избранного.';
        } else {
            Favorite::create($attributes);
            $message = 'Товар добавлен в избранное.';
        }

        return redirect()->back()->with('success', $message);
    }
}




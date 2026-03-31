<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $newProducts = Product::where('is_active', true)
            ->latest()
            ->take(8)
            ->with('images')
            ->get();

        $popularProducts = Product::where('is_active', true)
            ->where('is_popular', true)
            ->latest()
            ->take(8)
            ->with('images')
            ->get();

        $reviews = Review::where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('newProducts', 'popularProducts', 'reviews'));
    }

    public function reviews()
    {
        $reviews = Review::where('is_active', true)
            ->latest()
            ->paginate(12);

        return view('pages.reviews', compact('reviews'));
    }

    public function storeReview(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'text' => ['required', 'string', 'max:2000'],
        ]);

        $validated['user_id'] = auth()->id();

        Review::create($validated);

        return redirect()->back()->with('success', 'Спасибо за отзыв! Он будет опубликован после проверки.');
    }
}




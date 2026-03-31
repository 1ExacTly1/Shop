<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::orderByDesc('created_at')->paginate(30);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'is_active' => ['nullable', 'boolean'],
        ]);

        $review->update([
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.reviews.index')->with('success', 'Статус отзыва обновлен.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('success', 'Отзыв удален.');
    }
}




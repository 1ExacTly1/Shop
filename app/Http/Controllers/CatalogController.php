<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        $productsQuery = Product::with('images', 'category')
            ->where('is_active', true);

        // Фильтр по категории
        if ($request->filled('category')) {
            $productsQuery->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->string('category'));
            });
        }

        // Фильтр по цене
        if ($request->filled('price_min')) {
            $productsQuery->where('price', '>=', (float) $request->input('price_min'));
        }

        if ($request->filled('price_max')) {
            $productsQuery->where('price', '<=', (float) $request->input('price_max'));
        }

        // Сортировка
        $sort = $request->input('sort', 'new');
        match ($sort) {
            'price_asc' => $productsQuery->orderBy('price'),
            'price_desc' => $productsQuery->orderByDesc('price'),
            'popular' => $productsQuery->orderByDesc('is_popular')->orderByDesc('created_at'),
            default => $productsQuery->orderByDesc('created_at'),
        };

        $products = $productsQuery->paginate(12)->withQueryString();

        return view('catalog.index', compact('categories', 'products', 'sort'));
    }

    public function category(string $slug, Request $request)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $request->merge(['category' => $slug]);

        return $this->index($request)->with('currentCategory', $category);
    }

    public function show(string $slug)
    {
        $product = Product::with('images', 'category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $related = Product::with('images')
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('catalog.show', compact('product', 'related'));
    }

    // Маршрут для AJAX "показать ещё" (возвращает небольшую HTML-вёрстку карточек)
    public function loadMore(Request $request)
    {
        $page = (int) $request->input('page', 2);

        $request->merge(['page' => $page]);

        $response = $this->index($request);

        /** @var \Illuminate\View\View $view */
        $view = $response->getOriginalContent();

        // В реальном проекте здесь лучше сделать отдельный partial, но для ТЗ можно вернуть HTML списка.
        return response()->json([
            'html' => view('catalog._cards', [
                'products' => $view['products'],
            ])->render(),
            'next_page' => $view['products']->currentPage() < $view['products']->lastPage()
                ? $view['products']->currentPage() + 1
                : null,
        ]);
    }
}




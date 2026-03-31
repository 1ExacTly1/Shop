<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'images'])->orderByDesc('created_at')->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'slug'        => ['nullable', 'string', 'max:255', 'unique:products,slug'],
            'category_id' => ['required', 'exists:categories,id'],
            'price'       => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'sizes'       => ['nullable', 'string', 'max:255'],
            'colors'      => ['nullable', 'string', 'max:255'],
            'is_popular'  => ['nullable', 'boolean'],
            'is_active'   => ['nullable', 'boolean'],
            'images'      => ['nullable', 'array'],
            'images.*'    => ['image', 'max:4096'],
        ]);

        $validated['slug']       = $validated['slug'] ?? Str::slug($validated['name']);
        $validated['sizes']      = isset($validated['sizes']) ? array_map('trim', explode(',', $validated['sizes'])) : null;
        $validated['colors']     = isset($validated['colors']) ? array_map('trim', explode(',', $validated['colors'])) : null;
        $validated['is_popular'] = $request->boolean('is_popular');
        $validated['is_active']  = $request->boolean('is_active', true);

        $product = Product::create($validated);

        $this->saveImages($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Товар создан.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $product->load('images');

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'slug'        => ['nullable', 'string', 'max:255', 'unique:products,slug,' . $product->id],
            'category_id' => ['required', 'exists:categories,id'],
            'price'       => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'sizes'       => ['nullable', 'string', 'max:255'],
            'colors'      => ['nullable', 'string', 'max:255'],
            'is_popular'  => ['nullable', 'boolean'],
            'is_active'   => ['nullable', 'boolean'],
            'images'      => ['nullable', 'array'],
            'images.*'    => ['image', 'max:4096'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer', 'exists:product_images,id'],
        ]);

        $validated['slug']       = $validated['slug'] ?? Str::slug($validated['name']);
        $validated['sizes']      = isset($validated['sizes']) ? array_map('trim', explode(',', $validated['sizes'])) : null;
        $validated['colors']     = isset($validated['colors']) ? array_map('trim', explode(',', $validated['colors'])) : null;
        $validated['is_popular'] = $request->boolean('is_popular');
        $validated['is_active']  = $request->boolean('is_active', true);

        $product->update($validated);

        // Delete selected images
        if (!empty($validated['delete_images'])) {
            $toDelete = ProductImage::where('product_id', $product->id)
                ->whereIn('id', $validated['delete_images'])
                ->get();
            foreach ($toDelete as $img) {
                $fullPath = storage_path('app/public/' . $img->path);
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
                $img->delete();
            }
        }

        $this->saveImages($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Товар обновлен.');
    }

    public function destroy(Product $product)
    {
        // Delete product images from disk
        foreach ($product->images as $img) {
            $fullPath = storage_path('app/public/' . $img->path);
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Товар удален.');
    }

    private function saveImages(Request $request, Product $product): void
    {
        if (!$request->hasFile('images')) {
            return;
        }

        $sort = $product->images()->max('sort_order') ?? 0;

        foreach ($request->file('images') as $file) {
            $path = $file->store('products', 'public');
            ProductImage::create([
                'product_id' => $product->id,
                'path'       => $path,
                'sort_order' => ++$sort,
            ]);
        }
    }
}

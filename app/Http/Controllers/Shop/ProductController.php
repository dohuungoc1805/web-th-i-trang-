<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = Product::query()->where('is_active', true)->with(['images', 'category', 'variants']);

        if ($request->filled('category')) {
            $q->where('category_id', $request->integer('category'));
        }
        if ($request->filled('q')) {
            $s = $request->string('q');
            $q->where(function ($q2) use ($s) {
                $q2->where('name', 'like', '%'.$s.'%')->orWhere('description', 'like', '%'.$s.'%');
            });
        }
        if ($request->filled('min')) {
            $q->where('price', '>=', (float) $request->get('min'));
        }
        if ($request->filled('max')) {
            $q->where('price', '<=', (float) $request->get('max'));
        }
        $sort = $request->get('sort', 'newest');
        match ($sort) {
            'price_asc' => $q->orderBy('price'),
            'price_desc' => $q->orderByDesc('price'),
            'name' => $q->orderBy('name'),
            default => $q->latest(),
        };

        $products = $q->paginate(12)->withQueryString();
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();

        return view('shop.products.index', compact('products', 'categories'));
    }

    public function show(string $slug): View
    {
        $product = Product::query()->where('slug', $slug)->where('is_active', true)
            ->with(['images', 'category', 'variants' => function ($q) {
                $q->orderBy('size');
            }])
            ->firstOrFail();
        $reviews = $product->reviews()->where('is_approved', true)->with('user')->latest()->take(20)->get();

        return view('shop.products.show', compact('product', 'reviews'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = Product::query()->with('category');
        if ($request->filled('q')) {
            $s = $request->string('q');
            $q->where('name', 'like', '%'.$s.'%');
        }
        $products = $q->latest()->paginate(20)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request, null, true);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['main_image'] = $request->file('image')->store('products', 'public');
        $variants = array_values(array_filter($data['variants'], fn ($v) => ! empty($v['size']) && ! empty($v['color'])));
        if (count($variants) < 1) {
            return back()->with('error', 'Add at least one variant with size and color.')->withInput();
        }
        unset($data['variants'], $data['image'], $data['gallery']);
        $product = null;
        DB::transaction(function () use (&$product, $data, $request, $variants) {
            $product = Product::query()->create($data);
            foreach ($variants as $v) {
                ProductVariant::query()->create([
                    'product_id' => $product->id,
                    'size' => $v['size'],
                    'color' => $v['color'],
                    'sku' => $v['sku'] ?? null,
                    'price' => $v['price'] ?? null,
                    'stock' => (int) $v['stock'],
                ]);
            }
            if ($request->hasFile('gallery')) {
                $pos = 0;
                foreach ($request->file('gallery') as $file) {
                    $path = $file->store('products', 'public');
                    ProductImage::query()->create([
                        'product_id' => $product->id,
                        'path' => $path,
                        'position' => $pos++,
                    ]);
                }
            }
        });

        return redirect()->route('admin.products.index')->with('status', 'Product created.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'variants']);
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request, $product->id, false);
        if ($request->hasFile('image')) {
            $data['main_image'] = $request->file('image')->store('products', 'public');
        }
        $variants = array_values(array_filter($data['variants'], fn ($v) => ! empty($v['size']) && ! empty($v['color'])));
        if (count($variants) < 1) {
            return back()->with('error', 'Add at least one variant.')->withInput();
        }
        unset($data['variants'], $data['image'], $data['gallery']);
        if (! isset($data['main_image'])) {
            unset($data['main_image']);
        }
        DB::transaction(function () use ($request, $product, $data, $variants) {
            $product->update($data);
            $product->variants()->delete();
            foreach ($variants as $v) {
                ProductVariant::query()->create([
                    'product_id' => $product->id,
                    'size' => $v['size'],
                    'color' => $v['color'],
                    'sku' => $v['sku'] ?? null,
                    'price' => $v['price'] ?? null,
                    'stock' => (int) $v['stock'],
                ]);
            }
            if ($request->hasFile('gallery')) {
                $pos = (int) $product->images()->max('position') + 1;
                foreach ($request->file('gallery') as $file) {
                    $path = $file->store('products', 'public');
                    ProductImage::query()->create([
                        'product_id' => $product->id,
                        'path' => $path,
                        'position' => $pos++,
                    ]);
                }
            }
        });

        return redirect()->route('admin.products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        DB::transaction(function () use ($product) {
            foreach ($product->images as $img) {
                Storage::disk('public')->delete($img->path);
            }
            if (! empty($product->main_image)) {
                Storage::disk('public')->delete($product->main_image);
            }
            $product->delete();
        });

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }

    private function validateProduct(Request $request, ?int $productId = null, bool $requireImage = false): array
    {
        $rules = [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|max:64',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'image' => ($requireImage ? 'required' : 'nullable').'|image|max:4096',
            'gallery.*' => 'nullable|image|max:4096',
            'variants' => 'required|array|min:1',
            'variants.*.size' => 'required|string|max:32',
            'variants.*.color' => 'required|string|max:64',
            'variants.*.sku' => 'nullable|string|max:64',
            'variants.*.stock' => 'required|integer|min:0',
            'variants.*.price' => 'nullable|numeric|min:0',
        ];
        $data = $request->validate($rules);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;
        while (Product::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }
}

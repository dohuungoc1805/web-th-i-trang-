@extends('layouts.admin')
@section('title', 'Edit product')
@section('content')
    <h1 class="text-xl font-semibold mb-4">Edit product</h1>
    <form method="post" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="max-w-2xl space-y-3 text-sm">@csrf @method('PUT')
        <div>
            <label>Category</label>
            <select name="category_id" class="w-full border rounded" required>@foreach($categories as $c)<option value="{{ $c->id }}" @selected($product->category_id==$c->id)>{{ $c->name }}</option>@endforeach</select>
        </div>
        <div><label>Name</label><input name="name" class="w-full border rounded" required value="{{ old('name', $product->name) }}"/></div>
        <div><label>Description</label><textarea name="description" class="w-full border rounded" rows="3">{{ old('description', $product->description) }}</textarea></div>
        <div class="grid grid-cols-2 gap-2">
            <div><label>Price</label><input name="price" type="number" step="0.01" class="w-full border rounded" required value="{{ old('price', $product->price) }}"/></div>
            <div><label>Compare at</label><input name="compare_price" type="number" step="0.01" class="w-full border rounded" value="{{ old('compare_price', $product->compare_price) }}"/></div>
        </div>
        <div><label>SKU</label><input name="sku" class="w-full border rounded" value="{{ old('sku', $product->sku) }}"/></div>
        <div>
            <p>Current: @if($product->main_image)<img src="{{ $product->mainImageUrl() }}" class="h-16" />@else—@endif</p>
            <label>Replace main image (optional)</label>
            <input name="image" type="file" accept="image/*" class="w-full" />
        </div>
        <div><label>Add gallery</label><input name="gallery[]" type="file" accept="image/*" multiple class="w-full" /></div>
        <div class="flex gap-3">
            <label class="flex items-center gap-1"><input type="checkbox" name="is_featured" value="1" @checked($product->is_featured) /> Featured</label>
            <label class="flex items-center gap-1"><input type="checkbox" name="is_active" value="1" @checked($product->is_active) /> Active</label>
        </div>
        <h2 class="font-medium pt-2">Variants</h2>
        @php
            $vars = old('variants', $product->variants->map(fn ($v) => [
                'size' => $v->size,
                'color' => $v->color,
                'sku' => $v->sku,
                'stock' => $v->stock,
                'price' => $v->price,
            ])->values()->all());
        @endphp
        @foreach(array_pad($vars, 5, ['size'=>'','color'=>'','sku'=>'','stock'=>0,'price'=>null]) as $i => $v)
        <div class="grid grid-cols-4 gap-1 border p-2 rounded">
            <input name="variants[{{ $i }}][size]" placeholder="Size" class="border rounded" value="{{ $v['size'] ?? '' }}" />
            <input name="variants[{{ $i }}][color]" placeholder="Color" class="border rounded" value="{{ $v['color'] ?? '' }}" />
            <input name="variants[{{ $i }}][stock]" type="number" class="border rounded" value="{{ $v['stock'] ?? 0 }}" />
            <input name="variants[{{ $i }}][price]" type="number" step="0.01" placeholder="Override" class="border rounded" value="{{ $v['price'] ?? '' }}" />
            <input name="variants[{{ $i }}][sku]" placeholder="SKU" class="border rounded col-span-4" value="{{ $v['sku'] ?? '' }}" />
        </div>
        @endforeach
        <button class="bg-slate-900 text-white rounded px-3 py-1" type="submit">Update</button>
    </form>
@endsection

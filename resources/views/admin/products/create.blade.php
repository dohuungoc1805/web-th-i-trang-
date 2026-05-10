@extends('layouts.admin')
@section('title', 'New product')
@section('content')
    <h1 class="text-xl font-semibold mb-4">New product</h1>
    <form method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="max-w-2xl space-y-3 text-sm">@csrf
        <div>
            <label class="block text-slate-600">Category</label>
            <select name="category_id" class="w-full border rounded" required>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
        </div>
        <div><label class="block">Name</label><input name="name" class="w-full border rounded" required value="{{ old('name') }}"/></div>
        <div><label class="block">Description</label><textarea name="description" class="w-full border rounded" rows="3">{{ old('description') }}</textarea></div>
        <div class="grid grid-cols-2 gap-2">
            <div><label>Price</label><input name="price" type="number" step="0.01" class="w-full border rounded" required value="{{ old('price') }}"/></div>
            <div><label>Compare at</label><input name="compare_price" type="number" step="0.01" class="w-full border rounded" value="{{ old('compare_price') }}"/></div>
        </div>
        <div><label>SKU</label><input name="sku" class="w-full border rounded" value="{{ old('sku') }}"/></div>
        <div><label>Main image (required)</label><input name="image" type="file" accept="image/*" required class="w-full" /></div>
        <div><label>Gallery</label><input name="gallery[]" type="file" accept="image/*" multiple class="w-full" /></div>
        <div class="flex gap-3"><label class="flex items-center gap-1"><input type="checkbox" name="is_featured" value="1" /> Featured</label>
        <label class="flex items-center gap-1"><input type="checkbox" name="is_active" value="1" checked /> Active</label></div>
        <h2 class="font-medium pt-2">Variants (at least 1 row)</h2>
        @for($i=0;$i<3;$i++)
        <div class="grid grid-cols-4 gap-1 border p-2 rounded">
            <input name="variants[{{ $i }}][size]" placeholder="Size" class="border rounded" value="{{ old("variants.$i.size") }}" />
            <input name="variants[{{ $i }}][color]" placeholder="Color" class="border rounded" value="{{ old("variants.$i.color") }}" />
            <input name="variants[{{ $i }}][stock]" type="number" placeholder="Stock" class="border rounded" value="{{ old("variants.$i.stock",0) }}" />
            <input name="variants[{{ $i }}][price]" type="number" step="0.01" placeholder="Override price" class="border rounded" value="{{ old("variants.$i.price") }}" />
        </div>
        @endfor
        <p class="text-xs text-slate-500">Leave size/color empty on unused rows — first row must be filled. For simplicity use filled rows consecutively.</p>
        <button class="bg-slate-900 text-white rounded px-3 py-1" type="submit">Create</button>
    </form>
@endsection

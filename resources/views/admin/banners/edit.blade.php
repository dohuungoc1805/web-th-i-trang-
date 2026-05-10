@extends('layouts.admin')
@section('title', 'Edit banner')
@section('content')
    <h1 class="text-xl font-semibold mb-3">Edit banner</h1>
    <form method="post" action="{{ route('admin.banners.update', $banner) }}" enctype="multipart/form-data" class="max-w-md space-y-2 text-sm">@csrf @method('PUT')
        <input class="w-full border rounded" name="title" value="{{ old('title', $banner->title) }}" required />
        <input class="w-full border rounded" name="link_url" value="{{ old('link_url', $banner->link_url) }}" />
        <input class="w-full border rounded" name="sort_order" type="number" value="{{ old('sort_order', $banner->sort_order) }}" />
        <input class="w-full border rounded" name="starts_at" type="datetime-local" value="{{ old('starts_at', $banner->starts_at?->format('Y-m-d\TH:i')) }}" />
        <input class="w-full border rounded" name="ends_at" type="datetime-local" value="{{ old('ends_at', $banner->ends_at?->format('Y-m-d\TH:i')) }}" />
        <label class="flex gap-2"><input type="checkbox" name="is_active" value="1" @checked($banner->is_active) /> Active</label>
        <p>Current image: <img src="{{ $banner->imagePublicUrl() }}" class="h-20 inline" alt="" /></p>
        <input name="image" type="file" accept="image/*" />
        <button class="bg-slate-900 text-white rounded px-3 py-1" type="submit">Update</button>
    </form>
@endsection

@extends('layouts.admin')
@section('title', 'New banner')
@section('content')
    <h1 class="text-xl font-semibold mb-3">New banner</h1>
    <form method="post" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" class="max-w-md space-y-2 text-sm">@csrf
        <input class="w-full border rounded" name="title" required value="{{ old('title') }}" />
        <input class="w-full border rounded" name="link_url" type="text" placeholder="/products or https://..." value="{{ old('link_url') }}" />
        <input class="w-full border rounded" name="sort_order" type="number" value="{{ old('sort_order',0) }}" />
        <input class="w-full border rounded" name="starts_at" type="datetime-local" />
        <input class="w-full border rounded" name="ends_at" type="datetime-local" />
        <label class="flex gap-2"><input type="checkbox" name="is_active" value="1" checked /> Active</label>
        <input name="image" type="file" accept="image/*" required />
        <button class="bg-slate-900 text-white rounded px-3 py-1" type="submit">Save</button>
    </form>
@endsection

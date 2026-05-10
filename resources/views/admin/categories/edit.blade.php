@extends('layouts.admin')
@section('title', 'Edit category')
@section('content')
    <h1 class="text-xl font-semibold mb-4">Edit category</h1>
    <form method="post" action="{{ route('admin.categories.update', $category) }}" class="max-w-md space-y-2">@csrf @method('PUT')
        <input name="name" class="w-full border rounded" required value="{{ old('name', $category->name) }}" />
        <select name="parent_id" class="w-full border rounded">
            <option value="">— Parent —</option>
            @foreach($parents as $p)<option value="{{ $p->id }}" @selected($category->parent_id==$p->id)>{{ $p->name }}</option>@endforeach
        </select>
        <input name="position" type="number" class="w-full border rounded" value="{{ old('position', $category->position) }}" />
        <label class="text-sm flex gap-2 items-center"><input type="checkbox" name="is_active" value="1" @checked($category->is_active) /> Active</label>
        <button class="bg-slate-900 text-white rounded px-3 py-1" type="submit">Update</button>
    </form>
@endsection

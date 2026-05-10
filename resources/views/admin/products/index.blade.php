@extends('layouts.admin')
@section('title', 'Products')
@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold">Products</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-slate-900 text-white text-sm rounded px-3 py-1">Add product</a>
    </div>
    <form method="get" class="mb-3 flex gap-2 text-sm">
        <input name="q" class="border rounded px-2" value="{{ request('q') }}" placeholder="Search" />
        <button class="bg-slate-200 rounded px-2" type="submit">Filter</button>
    </form>
    <div class="bg-white rounded border divide-y text-sm">
        @foreach($products as $p)
            <div class="p-2 flex justify-between items-center">
                <div><a href="{{ route('products.show', $p->slug) }}" class="font-medium" target="_blank">{{ $p->name }}</a> <span class="text-slate-500">({{ $p->category?->name }})</span></div>
                <div>
                    <a class="underline" href="{{ route('admin.products.edit', $p) }}">Edit</a>
                    <form class="inline" method="post" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
@endsection

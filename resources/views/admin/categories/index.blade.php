@extends('layouts.admin')
@section('title', 'Categories')
@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold">Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="bg-slate-900 text-white text-sm rounded px-3 py-1">Add</a>
    </div>
    <table class="w-full text-sm bg-white rounded border">
        <thead><tr class="text-left border-b"><th class="p-2">Name</th><th>Slug</th><th>Active</th><th></th></tr></thead>
        <tbody>
        @foreach($categories as $c)
            <tr class="border-b">
                <td class="p-2">{{ $c->name }}</td>
                <td>{{ $c->slug }}</td>
                <td>{{ $c->is_active ? 'Yes' : 'No' }}</td>
                <td class="p-2"><a href="{{ route('admin.categories.edit', $c) }}" class="underline">Edit</a>
                    <form class="inline" method="post" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $categories->links() }}</div>
@endsection

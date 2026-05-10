@extends('layouts.admin')
@section('title', 'Banners')
@section('content')
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-semibold">Banners</h1>
        <a href="{{ route('admin.banners.create') }}" class="bg-slate-900 text-white text-sm rounded px-3 py-1">Add</a>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        @foreach($banners as $b)
            <div class="border rounded bg-white overflow-hidden">
                <img src="{{ $b->imagePublicUrl() }}" class="h-32 w-full object-cover" alt="" />
                <div class="p-2 text-sm flex justify-between">
                    <span>{{ $b->title }}</span>
                    <span>
                        <a href="{{ route('admin.banners.edit', $b) }}">Edit</a>
                        <form class="inline" method="post" action="{{ route('admin.banners.destroy', $b) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>
                    </span>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $banners->links() }}</div>
@endsection

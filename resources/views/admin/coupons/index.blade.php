@extends('layouts.admin')
@section('title', 'Coupons')
@section('content')
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-semibold">Coupons</h1>
        <a href="{{ route('admin.coupons.create') }}" class="bg-slate-900 text-white text-sm rounded px-3 py-1">Add</a>
    </div>
    <table class="w-full text-sm bg-white border rounded">
        <thead><tr class="text-left border-b"><th class="p-2">Code</th><th>Type</th><th>Value</th><th>Used</th><th>Active</th><th></th></tr></thead>
        <tbody>
        @foreach($coupons as $c)
            <tr class="border-b">
                <td class="p-2 font-mono">{{ $c->code }}</td>
                <td>{{ $c->type }}</td>
                <td>{{ $c->value }}</td>
                <td>{{ $c->used_count }} / {{ $c->max_uses ?? '∞' }}</td>
                <td>{{ $c->is_active ? 'Y' : 'N' }}</td>
                <td class="p-2"><a href="{{ route('admin.coupons.edit', $c) }}">Edit</a>
                <form class="inline" method="post" action="{{ route('admin.coupons.destroy', $c) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $coupons->links() }}</div>
@endsection

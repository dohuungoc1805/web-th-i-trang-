@extends('layouts.admin')
@section('title', 'Users')
@section('content')
    <h1 class="text-2xl font-semibold mb-4">Users</h1>
    <form method="get" class="mb-3"><input name="q" class="border rounded px-2 text-sm" value="{{ request('q') }}" placeholder="Search" /></form>
    <table class="w-full text-sm bg-white border rounded">
        <thead><tr class="text-left border-b"><th class="p-2">Name</th><th>Email</th><th>Blocked</th><th></th></tr></thead>
        <tbody>
        @foreach($users as $u)
            <tr class="border-b">
                <td class="p-2">{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->is_blocked ? 'Yes' : 'No' }}</td>
                <td>
                    <form method="post" action="{{ route('admin.users.toggle-block', $u) }}">@csrf
                        <button class="text-sm underline" type="submit">Toggle block</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $users->links() }}</div>
@endsection

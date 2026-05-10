@extends('layouts.admin')
@section('title', 'Reviews')
@section('content')
    <h1 class="text-2xl font-semibold mb-4">Pending reviews</h1>
    <div class="space-y-3">
        @forelse($reviews as $r)
            <div class="border rounded bg-white p-3 text-sm">
                <p class="font-medium">{{ $r->product->name }} — {{ $r->rating }}/5 by {{ $r->user->email }}</p>
                <p class="text-slate-600">{{ $r->comment }}</p>
                <form method="post" action="{{ route('admin.reviews-moderation.approve', $r) }}" class="inline">@csrf<button class="text-emerald-700 mr-2" type="submit">Approve</button></form>
                <form method="post" action="{{ route('admin.reviews-moderation.reject', $r) }}" class="inline">@csrf @method('DELETE')<button class="text-red-600" type="submit">Reject</button></form>
            </div>
        @empty
            <p class="text-slate-500">No pending reviews.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $reviews->links() }}</div>
@endsection

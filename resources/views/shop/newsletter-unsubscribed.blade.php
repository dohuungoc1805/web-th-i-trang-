@extends('layouts.shop')

@section('title', 'Newsletter')

@section('content')
    <h1 class="text-2xl font-semibold">Unsubscribed</h1>
    <p class="text-stone-600 mt-2">You will no longer receive our newsletter.</p>
    <a href="{{ route('home') }}" class="text-sm underline mt-4 inline-block">Back home</a>
@endsection

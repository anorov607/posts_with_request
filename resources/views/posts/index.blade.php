@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
    <h1>All Posts</h1>

    @forelse ($posts as $post)
        <x-post-card :post="$post" />
    @empty
        <p>No posts yet. <a href="{{ route('posts.create') }}">Create one</a>.</p>
    @endforelse

    @if (session('message'))
        <span>{{ session('message') }}</span>
    @endif
@endsection
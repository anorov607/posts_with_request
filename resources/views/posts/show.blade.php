@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article>
        <h1>{{ $post->title }}</h1>
        <span class="badge">{{ $post->status }}</span>
        <div>{{ $post->body }}</div>
        
    </article>
    <a href="{{ route('posts.edit', $post) }}">Edit</a>
    
    <form action="{{ route('posts.destroy', $post) }}" method="POST">
        @csrf
        @method('DELETE')
        
        <button type="submit" onclick="return confirm('Are you sure?')">Delete Post</button>
    </form>


    <a href="{{ route('posts.index') }}">&larr; Back to all posts</a>
@endsection
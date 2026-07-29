@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
    <form action="{{ route( 'posts.update' , $post) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{ $post->title }}"><br><br>
        @error('title')
            <span>{{ $message }}</span>
        @enderror
        <textarea name="body">{{ $post->body }}</textarea><br><br>
        @error('body')
            <span>{{ $message }}</span>
        @enderror
        
        <button type="submit">Edit</button>
    </form>
@endsection
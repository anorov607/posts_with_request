@extends('layouts.app')

@section('title', 'Create')

@section('content')
    <form action="{{ route( 'posts.store' ) }}" method="POST">
        @csrf
        <input type="text" name="title" value="{{ old('title') }}"><br><br>
        @error('title')
            <span>{{ $message }}</span>
        @enderror
        <textarea name="body">{{ old('body') }}</textarea><br><br>
        @error('body')
            <span>{{ $message }}</span>
        @enderror
        
        <button type="submit">Save</button>
    </form>
@endsection
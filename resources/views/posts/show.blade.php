@extends('layouts.app')

@section('title', 'Post Details')

@section('content');

    <h2>Post Details</h2>
    <div class="card">
        <div class="card-header">
            <h3>{{ $post->title }}</h3>
        </div>
        <div class="card-body">
            <p>{{ $post->description }}</p>
            @if ($post->image)
                <img src="{{ $post->image }}" alt="Post Image" class="img-fluid">
            @else
                <p>No image available.</p>
            @endif
        </div>
        <div class="card-footer">
            <a href="{{ route('posts.index') }}" class="btn btn-primary">Back to Post List</a>
        </div>
    </div>

@endsection

@extends('layouts.app')

@section('title', 'edit posts')

@section('content')
    <h2>Create Post</h2>
    <form action="{{ url('posts/'.$post->id.'/update') }}" method="POST">
        @csrf
        @method('PATCH')
        <div class="mb-3">
            <label for="title" class="form-label">Title: </label>
            <input type="text" class="form-control" name="title" value="{{ $post->title }}">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description: </label>
            <textarea name="description" class="form-control" id="area" rows="5">
                {{ $post->description }}
                </textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Default file input example</label>
            <input class="form-control" name="image" type="file" id="formFile" {{ $post->image }}>
        </div>

        <button type="submit" class="btn btn-success">Submit</button>
    </form>
@endsection

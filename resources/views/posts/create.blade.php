@extends('layouts.app')

<style>
    #area {
        resize: none;
    }
</style>
@section('content')
    <h2>Create Post</h2>
    <form action="{{ url('posts') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Title: </label>
            <input type="text" class="form-control" name="title" value="{{ old('title') }}">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description: </label>
            <textarea name="description" class="form-control" id="area" rows="5">
                     {{ old('description') }}
                </textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Default file input example</label>
            <input class="form-control" name="image" type="file" id="formFile" {{ old('image') }}>
        </div>

        <button type="submit" class="btn btn-success">Submit</button>
    </form>
@endsection

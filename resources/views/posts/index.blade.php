@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('title', 'Post List')

@section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Post List</h1>
            <a href="{{ url('posts/create') }}" class="btn btn-primary">Create New Post</a>
        </div>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="" method="GET">
            <div class="input-group mb-3">
                <input type="text" name="title" class="form-control" placeholder="search title"  value="{{ $title }}" aria-label="search"
                    aria-describedby="button-addon2">
                <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Search</button>
            </div>
        </form>     
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <td>{{ ($posts->currentpage() - 1) * $posts->perpage() + $loop->index + 1 }}</td>
                        <td>{{ $post->title }}</td>
                        <td>{{ Str::limit($post->description, 50, '...') }}</td>
                        <td>
                            <a href="{{ url('posts/' . $post->id . '/show') }}" class="btn btn-sm btn-success">Show</a>
                            <a href="{{ url('posts/' . $post->id . '/edit') }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ url('posts/' . $post->id . '/delete') }}" method="POST"
                                style="display:inline;" onsubmit="return confirm('Yakin mau hapus blog ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $posts->links() }}
    </div>
@endsection

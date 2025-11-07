<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $title = $request->title;
        $desc = $request->description;

        $posts = DB::table('posts')->where('title', 'LIKE', '%' . $title . '%')->orderBy('id', 'desc')->paginate(10);

        return view('posts.index', compact('posts', 'title'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:posts,title',
            'description' => 'required|string',
            'image' => 'nullable|string' // kalau simpan URL, jangan pakai 'image'
        ]);

        $post = DB::table('posts')->insert([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $request->image
        ]);

        return redirect()->route('posts.index');
    }

    public function show($id)
    {
        $post = DB::table('posts')->where('id', $id)->first();

        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = DB::table('posts')->where('id', $id)->first();

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        // validate incoming data
        $request->validate([
            'title' => "required|string|max:255|unique:posts,title,{$id}",
            'description' => 'required|string',
            'image' => 'nullable|image|max:5120' // max 5MB
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
        ];

        // handle image upload if present
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('posts', 'public');

            // store the public URL (you must run `php artisan storage:link` in production/dev once)
            $data['image'] = asset('storage/' . $path);
        }

        DB::table('posts')->where('id', $id)->update($data);

        return redirect()->route('posts.index')->with('success', 'Post updated successfully');
    }

    public function destroy($id)
    {
        DB::table('posts')->where('id', $id)->delete($id);

        return redirect()->route('posts.index')->with('success', 'Post Deleted successfully');
    }
}

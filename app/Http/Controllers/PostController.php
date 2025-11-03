<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('auth');
    }

   
    public function index()
    {
       
        $posts = Post::where('user_id', Auth::id())->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
        ]);

        
        Post::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'body' => $validated['body'],
        ]);

        return redirect()->route('posts.index')->with('success', 'Post created successfully!');
    }

    
    public function show(Post $post)
    {
       
        if ($post->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action. This is not your post.');
        }
        return view('posts.show', compact('post'));
    }

    
    public function edit(Post $post)
    {
       
        if ($post->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action. This is not your post.');
        }
        return view('posts.edit', compact('post'));
    }

   
    public function update(Request $request, Post $post)
    {
       
        if ($post->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action. This is not your post.');
        }

        $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
        ]);

        $post->update($request->all());

        return redirect()->route('posts.index')->with('success', 'Post updated successfully!');
    }

    
    public function destroy(Post $post)
    {
        
        if ($post->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action. This is not your post.');
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }
}

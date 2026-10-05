<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function Symfony\Component\Clock\now;

class PostController extends Controller
{
    //list posts
    public function index()
    {
        //get post belongs to the logged in user
        $posts = Post::where('user_id', Auth::id())->get();
        return view('posts.index', compact('posts'));
    }

    //show create post form
    public function create()
    {
        return view('posts.create');
    }

    //store new post
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_public' => 'required|boolean',
        ]);

        //create the post
        $post = Auth::user()->posts()->create([
            'title' => $request->title, 
            'body' => $request->body, 
            'is_public' => $request->is_public,
            'published_at' => now(),
        ]);

        //handle file upload if exists (Spatie Media Library)
        if ($request->hasFile('image')) {
            $post->addMediaFromRequest('image')->toMediaCollection('images');
        }

        return redirect()->route('posts.index')->with('success', 'Post Created successfully!');
    }

    //show edit post form
    public function edit(Post $post)
    {
        //ensure the post belongs to the logged in user
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }
        return view('posts.edit', compact('post'));
    }

    //update post
    public function update(Request $request, Post $post)
    {
        //ensure the post belongs to the logged in user
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_public' => 'required|boolean',
        ]);

        //update basic fields
        $post->update($request->only('title', 'body', "is_public"));

        //handle file upload if exists (Spatie Media Library)
        if ($request->hasFile('image')) {
            $post->clearMediaCollection('images');
            $post->addMediaFromRequest('image')->toMediaCollection('images');
        }
        return redirect()->route('posts.index')->with('success', 'Post Updated successfully!');
    }

    //delete post
    public function destroy(Post $post)
    {
        //ensure the post belongs to the logged in user
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post Deleted successfully!');
    }

    //public post view (for guest users)
    public function publicIndex()
    {
        // Filter: Must be Published AND must be set to Public
        $posts = Post::where('published_at', '<=', now())
                    ->where('is_public', true) // <--- Only show public posts
                    ->with('user')
                    ->latest()
                    ->get();

        return view('public-index', compact('posts'));
    }

    //show single post
    public function show(Post $post)
    {
        // If the post is private, ensure only the owner can see it
        if (!$post->is_public && $post->user_id !== Auth::id()) {
             abort(403);
        }

        return view('posts.show', compact('post'));
    }
}

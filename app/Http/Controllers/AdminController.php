<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Post;


class AdminController extends Controller
{
    // dashboard overview
    public function index()
    {
        $totalUsers = User::count();
        $totalPosts = Post::count();
        $publicPosts = Post::where('is_public', true)->count();
        $privatePosts = Post::where('is_public', false)->count();
        
        // latest 5 posts
        $latestPosts = Post::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalUsers', 'totalPosts', 'publicPosts', 'privatePosts', 'latestPosts'));
    }

    // manage users list
    public function users()
    {
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    // delete user
    public function deleteUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete yourself!');
        }
        
        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }

    // manage posts list
    public function posts()
    {
        $posts = Post::with('user')->latest()->get();
        return view('admin.posts', compact('posts'));
    }

    // delete post
    public function deletePost(Post $post)
    {
        $post->delete();
        return back()->with('success', 'Post deleted by Admin.');
    }

    // toggle user admin status
    public function toggleAdmin(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot change your own role!');
        }

        $user->is_admin = !$user->is_admin; // toggle button
        $user->save();

        $status = $user->is_admin ? 'promoted to Admin' : 'demoted to User';
        return back()->with('success', "User has been $status.");
    }

    // post visibility toggle
    public function togglePostVisibility(Post $post)
    {
        $post->is_public = !$post->is_public;
        $post->save();

        $status = $post->is_public ? 'Public' : 'Private';
        return back()->with('success', "Post is now $status.");
    }
}
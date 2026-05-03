<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->latest()->get(); 

        return view('posts.index', compact('posts'));
    }

    public function showCreate()
    {
        return view('posts.create');
    }

    public function storePost(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'body' => 'required|string',
        ]);

        Post::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'body' => $request->body,
        ]);

        return redirect()->route('index')->with('success', 'Вы успешно создали пост!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // 1. Kuva kõik postitused avalehel
    public function index()
    {
        $posts = Post::latest()->get();
        return view('welcome', compact('posts'));
    }

    // 2. Kuva postituse loomise vorm
    public function create()
    {
        // Muudetud: viitab kaustale resources/views/posts/create.blade.php
        return view('posts.create');
    }

    // 3. Salvesta uus postitus andmebaasi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
            'image' => 'nullable|url',
        ]);

        Post::create($validated);

        return redirect('/')->with('success', 'Postitus on edukalt lisatud!');
    }

    // 4. Kuva üks postitus täispikalt
    public function show($id)
    {
        $post = Post::findOrFail($id);
        // Muudetud: viitab kaustale resources/views/posts/show.blade.php
        return view('posts.show', compact('post'));
    }
    // 5. Kustuta postitus andmebaasist
public function destroy($id)
{
    $post = Post::findOrFail($id);
    $post->delete();

    return redirect('/')->with('success', 'Postitus on edukalt kustutatud!');
}
}
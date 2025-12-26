<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Mostrar todos los posts
    public function index()
    {
        $posts = Post::latest()->get();
        return view('posts.index', compact('posts'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('posts.create');
    }

    // Guardar un nuevo post
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content'  => 'required',
        ]);

        Post::create($request->only('title', 'content'));

        return redirect()->route('posts.index')
                         ->with('success', 'Post creado correctamente');
    }

    // Mostrar un post individual
    public function show(Post $post)
    {
        $post->load('comments');// Muestra los comentarios
        return view('posts.show', compact('post'));
    }

    // Mostrar formulario de edición
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    // Actualizar un post
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content'  => 'required',
        ]);

        $post->update($request->only('title', 'content'));

        return redirect()->route('posts.index')
                         ->with('success', 'Post actualizado correctamente');
    }

    // Eliminar un post
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index')
                         ->with('success', 'Post eliminado correctamente');
    }
}

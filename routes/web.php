<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;

// Página de inicio → redirige a posts
Route::get('/', function () {
    return redirect()->route('posts.index');
});

// CRUD completo de Posts
Route::resource('posts', PostController::class);

// Comentarios
// Guardar comentario
Route::post('/comments', [CommentController::class, 'store'])
     ->name('comments.store');

// Eliminar comentario
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
     ->name('comments.destroy');

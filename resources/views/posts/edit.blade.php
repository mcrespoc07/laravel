@extends('layouts.app')

@section('content')
<h1>Editar Post</h1>

{{-- Formulario para actualizar un post --}}
<form action="{{ route('posts.update', $post->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="title" class="form-label">Título</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
    </div>
    <div class="mb-3">
        <label for="content" class="form-label">Contenido</label>
          {{-- Mostramos primero el valor anterior, sino el del post --}}
        <textarea name="content" class="form-control" rows="5" required>{{ old('content', $post->content) }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Actualizar</button>
</form>
@endsection

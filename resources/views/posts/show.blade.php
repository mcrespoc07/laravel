@extends('layouts.app')

@section('content')
<h1>{{ $post->title }}</h1>
<p>{{ $post->content }}</p>
<p><small>Creado el {{ $post->created_at->format('d/m/Y H:i') }}</small></p>

<hr>
{{-- SECCIÓN DE COMENTARIOS --}}
<h3>Comentarios</h3>

{{-- Lista de comentarios del post --}}
<ul class="list-group mb-3">
@forelse($post->comments as $comment)
    <li class="list-group-item">
        <strong>{{ $comment->author }}</strong>: {{ $comment->content }}
        <div class="text-muted small">
            {{ $comment->created_at->format('d/m/Y H:i') }}
        </div>
    </li>
@empty {{-- Si no hay comentarios --}}
    <li class="list-group-item">No hay comentarios todavía</li>
@endforelse
</ul>

{{-- FORMULARIO PARA AÑADIR COMENTARIO --}}
<h4>Agregar Comentario</h4>
<form action="{{ route('comments.store') }}" method="POST">
    @csrf
    {{-- Campo oculto con el ID del post --}}
    <input type="hidden" name="post_id" value="{{ $post->id }}">
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="author" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Comentario</label>
        <textarea name="content" class="form-control" rows="3" required></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enviar</button>
</form>

{{-- Enlace para volver a la lista de posts --}}
<a class="btn btn-secondary mt-3" href="{{ route('posts.index') }}">Volver a Posts</a>
@endsection

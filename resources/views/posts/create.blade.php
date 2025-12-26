{{-- Extiendemos la plantilla app.blade.php --}}
@extends('layouts.app')

{{-- Definimos la sección "content" --}}
@section('content')
<h1>Crear Post</h1>

{{-- Formulario para guardar un nuevo post --}}
<form action="{{ route('posts.store') }}" method="POST">
    @csrf
    {{-- Título del post --}}
    <div class="mb-3">
        <label for="title" class="form-label">Título</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
    </div>
    {{-- Contenido del post --}}
    <div class="mb-3">
        <label for="content" class="form-label">Contenido</label>
        <textarea name="content" class="form-control" rows="5" required>{{ old('content') }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>
@endsection

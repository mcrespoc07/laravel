@extends('layouts.app')

@section('content')
    <h1>Todos los Posts</h1>

    {{-- Si no hay posts, mostramos un mensaje --}}
    @if($posts->isEmpty())
        <p>No hay posts todavía.</p>
    @else
        {{-- Tabla para mostrar los posts --}}
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Creado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            {{-- Recorremos todos los posts --}}
                @foreach($posts as $post)
                    <tr>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a class="btn btn-info btn-sm" href="{{ route('posts.show', $post->id) }}">Ver</a>
                            <a class="btn btn-warning btn-sm" href="{{ route('posts.edit', $post) }}">Editar</a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Seguro que quieres eliminar este post?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection

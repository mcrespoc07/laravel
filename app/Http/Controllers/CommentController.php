<?php
// Indica que este archivo es parte de la carpeta Controllers
namespace App\Http\Controllers;

// Importa los modelos que vamos a usar, comentarios y formularios
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // MÉTODO PARA GUARDAR UN COMENTARIO NUEVO
    public function store(Request $request)
    {
        // Validamos que los datos estén bien
        $request->validate([
            'post_id' => 'required|exists:posts,id',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Creamos el comentario en la base de datos
        Comment::create([
        'post_id' => $request->post_id,
        'author' => $request->author,
        'content' => $request->content,
    ]);

        // Volvemos a la página anterior con mensaje de éxito
        return back()->with('success', 'Comentario agregado');
    }

    public function destroy(Comment $comment)
    {
        // Borramos el comentario
        $comment->delete();

        return back()->with('success', 'Comentario eliminado');
    }
}


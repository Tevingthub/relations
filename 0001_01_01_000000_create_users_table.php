<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Post;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $dados = $request->validate([
            'comentario' => ['required', 'string', 'max:1000'],
        ], [
            'comentario.required' => 'O comentário é obrigatório.',
            'comentario.max' => 'O comentário não pode ter mais de 1000 caracteres.',
        ]);

        $post->comentarios()->create([
            'user_id' => $request->user()->id,
            'conteudo' => $dados['comentario'],
        ]);

        return redirect()
            ->route('posts.index')
            ->with('success', 'Comentário publicado com sucesso!');
    }

    public function destroy(Request $request, Comentario $comentario)
    {
        abort_if($request->user()->cannot('delete', $comentario), 403);

        $comentario->delete();

        return redirect()
            ->route('posts.index')
            ->with('success', 'Comentário apagado com sucesso!');
    }
}

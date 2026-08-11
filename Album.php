<?php

namespace Tests\Feature;

use App\Models\Comentario;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComentarioTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitante_nao_pode_comentar(): void
    {
        $autor = User::factory()->create();
        $post = Post::create([
            'user_id' => $autor->id,
            'conteudo' => 'Post para receber comentários.',
        ]);

        $response = $this->post(route('comentarios.store', $post), [
            'comentario' => 'Comentário de visitante.',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('comentarios', 0);
    }

    public function test_usuario_logado_pode_comentar_no_post_de_outra_pessoa(): void
    {
        $autor = User::factory()->create();
        $comentador = User::factory()->create();
        $post = Post::create([
            'user_id' => $autor->id,
            'conteudo' => 'Post do autor.',
        ]);

        $response = $this->actingAs($comentador)->post(
            route('comentarios.store', $post),
            ['comentario' => 'Comentário permitido.']
        );

        $response->assertRedirect(route('posts.index'));
        $this->assertDatabaseHas('comentarios', [
            'post_id' => $post->id,
            'user_id' => $comentador->id,
            'conteudo' => 'Comentário permitido.',
        ]);
    }

    public function test_dono_pode_apagar_o_proprio_comentario(): void
    {
        $usuario = User::factory()->create();
        $post = Post::create([
            'user_id' => $usuario->id,
            'conteudo' => 'Post de teste.',
        ]);
        $comentario = Comentario::create([
            'post_id' => $post->id,
            'user_id' => $usuario->id,
            'conteudo' => 'Comentário do dono.',
        ]);

        $response = $this->actingAs($usuario)->delete(
            route('comentarios.destroy', $comentario)
        );

        $response->assertRedirect(route('posts.index'));
        $this->assertDatabaseMissing('comentarios', ['id' => $comentario->id]);
    }

    public function test_outro_usuario_nao_pode_apagar_o_comentario(): void
    {
        $dono = User::factory()->create();
        $outroUsuario = User::factory()->create();
        $post = Post::create([
            'user_id' => $dono->id,
            'conteudo' => 'Post de teste.',
        ]);
        $comentario = Comentario::create([
            'post_id' => $post->id,
            'user_id' => $dono->id,
            'conteudo' => 'Somente o dono pode apagar.',
        ]);

        $response = $this->actingAs($outroUsuario)->delete(
            route('comentarios.destroy', $comentario)
        );

        $response->assertForbidden();
        $this->assertDatabaseHas('comentarios', ['id' => $comentario->id]);
    }
}

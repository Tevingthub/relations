# Entrega — Comentários em Posts

## Banco de Dados e Models

- Migration: `database/migrations/2026_06_16_000040_create_comentarios_table.php`
- Model: `app/Models/Comentario.php`
- Campos: `conteudo`, `user_id` e `post_id`
- `Comentario belongsTo User`
- `Comentario belongsTo Post`
- `Post hasMany Comentario`
- `User hasMany Comentario`

## Autenticação

- Controller: `app/Http/Controllers/ComentarioController.php`
- Rota de cadastro: `POST /posts/{post}/comentarios`
- Rota de exclusão: `DELETE /comentarios/{comentario}`
- As duas rotas estão dentro do middleware `auth`

## Autorização Visual

- A view `resources/views/posts/index.blade.php` lista os comentários
- O botão de exclusão aparece apenas quando `auth()->id()` é igual ao
  `user_id` do comentário

## Autorização no Back-end

- A `ComentarioPolicy` permite apagar somente quando o usuário autenticado é
  o dono do comentário
- O método `destroy` retorna HTTP 403 quando outro usuário tenta forçar a
  exclusão

## Testes

O arquivo `tests/Feature/ComentarioTest.php` verifica:

- visitante não pode comentar;
- usuário autenticado pode comentar em post de outra pessoa;
- dono pode apagar o próprio comentário;
- outro usuário recebe HTTP 403 e o comentário permanece no banco.

## Execução

```bash
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan test
```

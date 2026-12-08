<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Session;
use App\Database\Connection;

/**
 * Datos editoriales del artículo: autor, categoría, relacionados y lecturas.
 */
class ArticuloService
{
    public function categoria(?int $categoriaId): ?object
    {
        if (!$categoriaId) {
            return null;
        }

        try {
            return Connection::table('blog_categorias')->where('id', $categoriaId)->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function autor(?int $autorId): ?object
    {
        if (!$autorId) {
            return null;
        }

        try {
            return Connection::table('users')->where('id', $autorId)->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function comentarios(int $postId): array
    {
        try {
            return Connection::table('blog_comentarios')
                ->where('blog_post_id', $postId)
                ->whereNull('parent_id')
                ->where('status', 'aprobado')
                ->orderByDesc('created_at')
                ->get();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function relacionados(object $post, int $limite = 3): array
    {
        $salida = [];

        if (!empty($post->categoria_id)) {
            $salida = $this->consultaRelacionados($post)
                ->where('blog_categorias.id', $post->categoria_id)
                ->limit($limite)
                ->get();
        }

        if (count($salida) < $limite) {
            $excluir = array_merge(
                [(int) $post->id],
                array_map(static fn(object $p): int => (int) $p->id, $salida)
            );

            try {
                $extra = $this->consultaRelacionados($post)
                    ->where('blog_posts.tipo', $post->tipo)
                    ->whereNotIn('blog_posts.id', $excluir)
                    ->limit($limite - count($salida))
                    ->get();
                $salida = array_merge($salida, $extra);
            } catch (\Throwable $e) {
                // Sin relacionados suficientes: se muestra solo lo encontrado.
            }
        }

        return array_slice($salida, 0, $limite);
    }

    /**
     * Incrementa el contador de lecturas una sola vez por sesión y artículo.
     * Si la migración `vistas` aún no está aplicada, no hace nada.
     */
    public function registrarVista(int $postId): void
    {
        $vistas = Session::get('_vistas', []);
        if (!is_array($vistas)) {
            $vistas = [];
        }

        if (isset($vistas[$postId])) {
            return;
        }

        try {
            $stmt = Connection::pdo()->prepare('UPDATE blog_posts SET vistas = vistas + 1 WHERE id = ?');
            $stmt->execute([$postId]);
        } catch (\Throwable $e) {
            return;
        }

        $vistas[$postId] = time();
        Session::set('_vistas', $vistas);
    }

    private function consultaRelacionados(object $post)
    {
        return Connection::table('blog_posts')
            ->leftJoin('blog_categorias', 'blog_categorias.id', '=', 'blog_posts.categoria_id')
            ->select(
                'blog_posts.*',
                'blog_categorias.nombre as categoria_nombre',
                'blog_categorias.slug as categoria_slug'
            )
            ->where('blog_posts.status', 'publicado')
            ->whereNull('blog_posts.deleted_at')
            ->where('blog_posts.id', '!=', (int) $post->id)
            ->whereRaw('(blog_posts.interes IS NULL OR blog_posts.interes != 1)')
            ->orderByDesc('blog_posts.published_at')
            ->orderByDesc('blog_posts.id');
    }
}

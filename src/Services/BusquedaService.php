<?php

declare(strict_types=1);

namespace App\Services;

use App\Database\Connection;

class BusquedaService
{
    private const LIMITE_RESULTADOS = 24;

    /**
     * Búsqueda pública: devuelve los posts completos para poder pintar
     * tarjetas con imagen, entradilla y metadatos.
     */
    public function buscarPosts(string $termino): array
    {
        if (mb_strlen(trim($termino)) < 2) {
            return [];
        }

        $termino = $this->sanitizarTermino($termino);

        if ($termino === '') {
            return [];
        }

        $filas = $this->consulta()
            ->whereRaw(
                "MATCH(`blog_posts`.`titulo`, `blog_posts`.`extracto`) AGAINST(? IN BOOLEAN MODE)",
                [$termino]
            )
            ->orderByDesc('blog_posts.published_at')
            ->orderByDesc('blog_posts.id')
            ->limit(self::LIMITE_RESULTADOS)
            ->get();

        if ($filas === []) {
            $filas = $this->consulta()
                ->whereRaw(
                    "(blog_posts.titulo LIKE ? OR blog_posts.extracto LIKE ?)",
                    ['%' . $termino . '%', '%' . $termino . '%']
                )
                ->orderByDesc('blog_posts.published_at')
                ->orderByDesc('blog_posts.id')
                ->limit(self::LIMITE_RESULTADOS)
                ->get();
        }

        return $filas;
    }

    /**
     * Búsqueda compacta usada por la API del panel y el buscador del admin.
     */
    public function buscarGlobal(string $termino): array
    {
        $resultados = [];

        foreach ($this->buscarPosts($termino) as $fila) {
            $resultados[] = [
                'tipo' => $fila->tipo,
                'titulo' => $fila->titulo,
                'url' => route('blog.show', ['slug' => $fila->slug]),
            ];
        }

        return $resultados;
    }

    private function consulta()
    {
        return Connection::table('blog_posts')
            ->leftJoin('blog_categorias', 'blog_categorias.id', '=', 'blog_posts.categoria_id')
            ->leftJoin('users', 'users.id', '=', 'blog_posts.autor_id')
            ->select(
                'blog_posts.*',
                'blog_categorias.nombre as categoria_nombre',
                'blog_categorias.slug as categoria_slug',
                'users.name as autor_nombre'
            )
            ->where('blog_posts.status', 'publicado')
            ->whereNull('blog_posts.deleted_at');
    }

    private function sanitizarTermino(string $termino): string
    {
        $termino = preg_replace('/[+\-<>()~!@"*]/', ' ', $termino);
        $termino = preg_replace('/\s+/', ' ', trim((string) $termino));

        if (mb_strlen((string) $termino) > 200) {
            $termino = mb_substr((string) $termino, 0, 200);
        }

        return (string) $termino;
    }
}

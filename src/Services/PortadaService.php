<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Database\Connection;
use App\Database\QueryBuilder;

/**
 * Reúne todos los bloques de la portada en una sola pasada.
 * Cada consulta falla de forma aislada: si una tabla o columna nueva no está
 * aplicada todavía, la portada sigue funcionando con lo que haya.
 */
class PortadaService
{
    private const PUBLICADO = 'publicado';

    /** Categoría que distingue las publicaciones de redes sociales. */
    public const CATEGORIA_REDES = 'redes-sociales';

    public function datos(): array
    {
        $destacados = $this->destacados();
        $idsDestacados = array_map(static fn(object $p): int => (int) $p->id, $destacados);

        $ultimas = $this->noticias(11, $idsDestacados);
        $idsUltimas = array_merge($idsDestacados, array_map(static fn(object $p): int => (int) $p->id, $ultimas));

        return [
            'destacados' => $destacados,
            'ultimas' => $ultimas,
            'masLeidas' => $this->masLeidas(5),
            'editorial' => $this->porTipo('opinion', 12),
            'redes' => $this->redes(6),
            'redesUrl' => $this->redesUrl(),
            'investigacion' => $this->porTipo('investigacion', 6),
            'interes' => $this->interes(3, $idsUltimas),
            'encuesta' => $this->encuesta(),
            'reto' => $this->reto(),
            'publicidad' => $this->publicidad(),
        ];
    }

    /**
     * Dos notas destacadas: las marcadas como `destacado`.
     * Si no hay suficientes, se completan con las más recientes.
     */
    public function destacados(): array
    {
        $salida = [];

        try {
            $filas = $this->base()
                ->where('blog_posts.destacado', 1)
                ->orderByDesc('blog_posts.published_at')
                ->orderByDesc('blog_posts.id')
                ->limit(2)
                ->get();
            $salida = $filas;
        } catch (\Throwable $e) {
            $salida = [];
        }

        if (count($salida) < 2) {
            $yaIncluidos = array_map(static fn(object $p): int => (int) $p->id, $salida);
            $extra = $this->ultimas(2 - count($salida), $yaIncluidos);
            $salida = array_merge($salida, $extra);
        }

        return array_slice($salida, 0, 2);
    }

    public function ultimas(int $limite, array $excluir = []): array
    {
        try {
            $query = $this->base()->orderByDesc('blog_posts.published_at')->orderByDesc('blog_posts.id');
            if ($excluir !== []) {
                $query = $query->whereNotIn('blog_posts.id', $excluir);
            }
            return $query->limit($limite)->get();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Pilar Noticias: solo tipo `noticia` y sin la categoría de redes sociales,
     * que tiene su propio bloque en la portada.
     */
    public function noticias(int $limite, array $excluir = []): array
    {
        try {
            $query = $this->base()
                ->where('blog_posts.tipo', 'noticia')
                ->whereRaw('(blog_categorias.slug IS NULL OR blog_categorias.slug <> ?)', [self::CATEGORIA_REDES]);

            if ($excluir !== []) {
                $query = $query->whereNotIn('blog_posts.id', $excluir);
            }

            return $query
                ->orderByDesc('blog_posts.published_at')
                ->orderByDesc('blog_posts.id')
                ->limit($limite)
                ->get();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Bloque de redes sociales: por categoría (nuevo criterio) y, mientras
     * queden publicaciones antiguas, también por el tipo `redes_sociales`.
     */
    public function redes(int $limite): array
    {
        try {
            return $this->base()
                ->whereRaw(
                    '(blog_categorias.slug = ? OR blog_posts.tipo = ?)',
                    [self::CATEGORIA_REDES, 'redes_sociales']
                )
                ->orderByDesc('blog_posts.published_at')
                ->orderByDesc('blog_posts.id')
                ->limit($limite)
                ->get();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function redesUrl(): string
    {
        try {
            $categoria = Connection::table('blog_categorias')
                ->where('slug', self::CATEGORIA_REDES)
                ->first();

            if ($categoria) {
                return url('/categoria/' . $categoria->slug);
            }
        } catch (\Throwable $e) {
            // Sin categoría todavía: se usa el filtro por tipo como respaldo.
        }

        return url('/blog?tipo=redes_sociales');
    }

    /**
     * Ranking real de lecturas. Requiere la columna `vistas` (migración 010).
     * Si no existe, se ordena por fecha para no romper la portada.
     */
    public function masLeidas(int $limite): array
    {
        try {
            return $this->base()
                ->orderByDesc('blog_posts.vistas')
                ->orderByDesc('blog_posts.published_at')
                ->limit($limite)
                ->get();
        } catch (\Throwable $e) {
            return $this->ultimas($limite);
        }
    }

    public function porTipo(string $tipo, int $limite): array
    {
        try {
            return $this->base()
                ->where('blog_posts.tipo', $tipo)
                ->orderByDesc('blog_posts.published_at')
                ->orderByDesc('blog_posts.id')
                ->limit($limite)
                ->get();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function interes(int $limite, array $excluir = []): array
    {
        try {
            $query = $this->baseConInteres()->where('blog_posts.interes', 1);
            if ($excluir !== []) {
                $query = $query->whereNotIn('blog_posts.id', $excluir);
            }
            $filas = $query
                ->orderByDesc('blog_posts.published_at')
                ->orderByDesc('blog_posts.id')
                ->limit($limite)
                ->get();
        } catch (\Throwable $e) {
            $filas = [];
        }

        if ($filas === []) {
            $filas = $this->ultimas($limite, $excluir);
        }

        return $filas;
    }

    public function encuesta(): ?array
    {
        try {
            $raw = $this->config()->obtener('encuesta_activa');
        } catch (\Throwable $e) {
            return null;
        }

        if (!is_array($raw) || empty($raw['pregunta']) || empty($raw['opciones'])) {
            return null;
        }

        $opciones = array_map(static fn($opcion): array => [
            'texto' => (string) ($opcion['texto'] ?? ''),
            'votos' => (int) ($opcion['votos'] ?? 0),
        ], array_values($raw['opciones']));

        return [
            'pregunta' => (string) $raw['pregunta'],
            'opciones' => $opciones,
            'total_votos' => array_sum(array_column($opciones, 'votos')),
        ];
    }

    public function reto(): ?array
    {
        try {
            $raw = $this->config()->obtener('reto_activa');
        } catch (\Throwable $e) {
            return null;
        }

        if (!is_array($raw) || empty($raw['pregunta']) || empty($raw['opciones'])) {
            return null;
        }

        $opciones = array_map(static fn($opcion): array => [
            'texto' => (string) ($opcion['texto'] ?? ''),
            'votos' => (int) ($opcion['votos'] ?? 0),
        ], array_values($raw['opciones']));

        $correcta = (int) ($raw['respuesta_correcta'] ?? -1);
        if ($correcta < 0 || $correcta >= count($opciones)) {
            $correcta = -1;
        }

        return [
            'pregunta' => (string) $raw['pregunta'],
            'opciones' => $opciones,
            'total_votos' => array_sum(array_column($opciones, 'votos')),
            'respuesta_correcta' => $correcta,
        ];
    }

    /**
     * Publicidad configurable. Si no hay HTML, la plantilla muestra el
     * bloque gris rotulado "Publicidad" (nunca queda un hueco roto).
     */
    public function publicidad(): ?string
    {
        try {
            $html = $this->config()->obtener('portada_publicidad_html', '');
        } catch (\Throwable $e) {
            return null;
        }
        $html = is_string($html) ? trim($html) : '';
        return $html !== '' ? $html : null;
    }

    private function base(): QueryBuilder
    {
        return $this->baseConInteres()
            ->whereRaw('(blog_posts.interes IS NULL OR blog_posts.interes != 1)');
    }

    private function baseConInteres(): QueryBuilder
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
            ->where('blog_posts.status', self::PUBLICADO)
            ->whereNull('blog_posts.deleted_at');
    }

    private function config(): ConfiguracionService
    {
        return App::make(ConfiguracionService::class);
    }
}

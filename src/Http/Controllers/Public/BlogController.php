<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Core\Response;
use App\Core\View;
use App\Database\Connection;
use App\Database\QueryBuilder;
use App\Services\ArticuloService;
use App\Services\NavegacionService;
use App\Services\PortadaService;

class BlogController
{
    private const TIPOS = ['noticia', 'opinion', 'investigacion', 'redes_sociales'];

    /** Pilares con URL limpia propia. */
    private const PILARES = [
        'noticia' => '/noticias',
        'opinion' => '/editorial',
        'investigacion' => '/investigacion',
    ];

    public function index(?string $tipoRuta = null): void
    {
        $tipo = $tipoRuta ?: ($_GET['tipo'] ?? null);

        if (!is_string($tipo) || !in_array($tipo, self::TIPOS, true)) {
            $tipo = null;
        }

        // Las URL antiguas /blog/{tipo} y /blog?tipo=... llevan al pilar.
        if ($tipo !== null && isset(self::PILARES[$tipo])) {
            $destino = url(self::PILARES[$tipo]);
            $pagina = (int) ($_GET['page'] ?? 0);
            if ($pagina > 1) {
                $destino .= '?page=' . $pagina;
            }
            header('Location: ' . $destino, true, 301);
            exit;
        }

        $this->listado($tipo);
    }

    /** Listado de un pilar (Noticias, Editorial, Investigación). */
    public function pilar(string $tipo): void
    {
        $this->listado(isset(self::PILARES[$tipo]) ? $tipo : null);
    }

    private function listado(?string $tipo): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $query = $this->base();

        if ($tipo !== null) {
            $query = $query->where('blog_posts.tipo', $tipo);

            // Redes sociales tiene su propia sección: no se mezcla en Noticias.
            if ($tipo === 'noticia') {
                $query = $query->whereRaw(
                    '(blog_categorias.slug IS NULL OR blog_categorias.slug <> ?)',
                    [PortadaService::CATEGORIA_REDES]
                );
            }
        }

        $paginator = $query
            ->orderByDesc('blog_posts.published_at')
            ->orderByDesc('blog_posts.id')
            ->paginate(12, $page);

        View::render('public.blog.index', [
            'paginator' => $paginator,
            'tipoActual' => $tipo,
            'categoria' => null,
            'menu' => (new NavegacionService())->categorias(),
            'categorias' => (new NavegacionService())->categorias(),
            'pageTitle' => $this->tituloListado($tipo, null),
        ]);
    }

    public function categoria(string $slug): void
    {
        $categoria = null;

        try {
            $categoria = Connection::table('blog_categorias')
                ->where('slug', $slug)
                ->first();
        } catch (\Throwable $e) {
            $categoria = null;
        }

        if (!$categoria) {
            Response::notFound();
            return;
        }

        $page = max(1, (int) ($_GET['page'] ?? 1));

        $paginator = $this->base()
            ->where('blog_posts.categoria_id', (int) $categoria->id)
            ->orderByDesc('blog_posts.published_at')
            ->orderByDesc('blog_posts.id')
            ->paginate(12, $page);

        View::render('public.blog.index', [
            'paginator' => $paginator,
            'tipoActual' => null,
            'categoria' => $categoria,
            'menu' => (new NavegacionService())->categorias(),
            'categorias' => (new NavegacionService())->categorias(),
            'pageTitle' => (string) $categoria->nombre . ' — AlphaLatam',
        ]);
    }

    public function show(string $slug): void
    {
        $post = Connection::table('blog_posts')
            ->where('slug', $slug)
            ->where('status', 'publicado')
            ->whereNull('deleted_at')
            ->first();

        if (!$post) {
            Response::notFound();
            return;
        }

        $servicio = new ArticuloService();
        $categoria = $servicio->categoria($post->categoria_id ? (int) $post->categoria_id : null);
        $autor = $servicio->autor($post->autor_id ? (int) $post->autor_id : null);
        $comentarios = $servicio->comentarios((int) $post->id);
        $relacionados = $servicio->relacionados($post, 3);

        try {
            $servicio->registrarVista((int) $post->id);
        } catch (\Throwable $e) {
            // Nunca se rompe la nota por el contador de lecturas.
        }

        $portada = (string) ($post->imagen_destacada_path ?? '');
        $descripcion = trim((string) ($post->extracto ?? ''));
        if ($descripcion === '') {
            $descripcion = str_limit(trim(strip_tags((string) ($post->contenido ?? ''))), 160);
        }

        $breadcrumbs = [];
        if ($categoria) {
            $breadcrumbs[] = [
                'nombre' => (string) $categoria->nombre,
                'url' => url('/categoria/' . $categoria->slug),
            ];
        }
        $breadcrumbs[] = ['nombre' => (string) $post->titulo, 'url' => ''];

        View::render('public.blog.show', [
            'post' => $post,
            'categoria' => $categoria,
            'autor' => $autor,
            'comentarios' => $comentarios,
            'relacionados' => $relacionados,
            'publicidad' => (new PortadaService())->publicidad(),
            'breadcrumbs' => $breadcrumbs,
            'pageTitle' => (string) $post->titulo . ' — AlphaLatam',
            'metaDescription' => $descripcion,
            'canonical' => url('/blog/post/' . $post->slug),
            'ogImage' => $portada !== '' ? asset('uploads/' . $portada) : '',
            'ogType' => 'article',
            'jsonLd' => $this->jsonLd($post, $autor, $categoria, $portada),
        ]);
    }

    private function base(): QueryBuilder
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

    private function tituloListado(?string $tipo, ?object $categoria): string
    {
        if ($categoria) {
            return (string) $categoria->nombre . ' — AlphaLatam';
        }

        $mapa = [
            'noticia' => 'Noticias',
            'opinion' => 'Editorial',
            'investigacion' => 'Investigación',
            'redes_sociales' => 'Redes sociales',
        ];

        return ($mapa[$tipo] ?? 'Todas las publicaciones') . ' — AlphaLatam';
    }

    private function jsonLd(object $post, ?object $autor, ?object $categoria, string $portada): array
    {
        $datos = [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => (string) $post->titulo,
            'description' => (string) ($post->extracto ?? ''),
            'datePublished' => date('c', strtotime((string) ($post->published_at ?? 'now'))),
            'dateModified' => date('c', strtotime((string) ($post->updated_at ?? $post->published_at ?? 'now'))),
            'mainEntityOfPage' => url('/blog/post/' . $post->slug),
            'author' => [
                '@type' => 'Person',
                'name' => $autor?->name ?? 'Redacción AlphaLatam',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'AlphaLatam',
                'url' => url('/'),
            ],
        ];

        if ($categoria) {
            $datos['articleSection'] = (string) $categoria->nombre;
        }

        if ($portada !== '') {
            $datos['image'] = [asset('uploads/' . $portada)];
        }

        return $datos;
    }
}

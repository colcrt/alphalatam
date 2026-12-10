<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Database\Connection;

/**
 * Sitemap XML generado desde la base de datos.
 *
 * Se sirve tanto en /sitemap como en /sitemap.xml. Solo incluye URLs que
 * existen en este sitio (portada, blog, categorías, artículos publicados,
 * denuncias y páginas legales); nunca rutas de módulos que no están activos,
 * para que Search Console no reciba 404 desde el sitemap.
 */
class SitemapController
{
    public function index(): void
    {
        if (ob_get_level() > 0) {
            ob_clean();
        }

        header('Content-Type: application/xml; charset=utf-8');

        try {
            $baseUrl = $this->baseUrl();
            $hoy = date('Y-m-d');

            $xml = new \SimpleXMLElement(
                '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"/>'
            );

            $this->agregar($xml, $baseUrl . '/', $hoy, 'daily', '1.0');
            $this->agregar($xml, $baseUrl . '/noticias', $hoy, 'daily', '0.9');
            $this->agregar($xml, $baseUrl . '/editorial', $hoy, 'daily', '0.9');
            $this->agregar($xml, $baseUrl . '/investigacion', $hoy, 'daily', '0.9');
            $this->agregar($xml, $baseUrl . '/blog', $hoy, 'daily', '0.7');

            // Categorías del blog.
            try {
                $categorias = Connection::table('blog_categorias')
                    ->select('slug')
                    ->orderBy('nombre')
                    ->get();

                foreach ($categorias as $categoria) {
                    $slug = trim((string) ($categoria->slug ?? ''));
                    if ($slug === '') {
                        continue;
                    }
                    $this->agregar($xml, $baseUrl . '/categoria/' . rawurlencode($slug), $hoy, 'weekly', '0.6');
                }
            } catch (\Throwable $e) {
                // Sin categorías: el sitemap sigue siendo válido.
            }

            // Artículos publicados (no borradores ni programados a futuro).
            try {
                $posts = Connection::table('blog_posts')
                    ->where('status', 'publicado')
                    ->whereNull('deleted_at')
                    // Las notas publicadas sin fecha (importadas o publicadas
                    // desde el formulario antes de este ajuste) también son
                    // visibles en el sitio: se incluyen igual que el resto.
                    ->whereRaw(
                        '(published_at IS NULL OR published_at <= ?)',
                        [date('Y-m-d H:i:s')]
                    )
                    ->select('slug', 'updated_at')
                    ->orderByDesc('updated_at')
                    ->get();

                foreach ($posts as $post) {
                    $slug = trim((string) ($post->slug ?? ''));
                    if ($slug === '') {
                        continue;
                    }
                    $lastmod = !empty($post->updated_at)
                        ? date('Y-m-d', strtotime((string) $post->updated_at))
                        : $hoy;
                    $this->agregar(
                        $xml,
                        $baseUrl . '/blog/post/' . rawurlencode($slug),
                        $lastmod,
                        'monthly',
                        '0.8'
                    );
                }
            } catch (\Throwable $e) {
                // Sin artículos: el sitemap sigue siendo válido.
            }

            $this->agregar($xml, $baseUrl . '/denuncias', $hoy, 'monthly', '0.5');
            $this->agregar($xml, $baseUrl . '/legal/quienes-somos', $hoy, 'yearly', '0.4');
            $this->agregar($xml, $baseUrl . '/legal/politica-editorial', $hoy, 'yearly', '0.4');
            $this->agregar($xml, $baseUrl . '/legal/terminos-y-condiciones', $hoy, 'yearly', '0.3');
            $this->agregar($xml, $baseUrl . '/legal/transparencia', $hoy, 'yearly', '0.3');
            $this->agregar($xml, $baseUrl . '/legal/politica-privacidad', $hoy, 'yearly', '0.3');
            $this->agregar($xml, $baseUrl . '/legal/politica-cookies', $hoy, 'yearly', '0.3');

            http_response_code(200);
            echo $xml->asXML();
        } catch (\Throwable $e) {
            http_response_code(500);
            echo '<?xml version="1.0" encoding="UTF-8"?>'
                . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>';
        }
    }

    private function agregar(\SimpleXMLElement $xml, string $loc, string $lastmod, string $freq, string $priority): void
    {
        $url = $xml->addChild('url');
        $url->addChild('loc', $loc);
        $url->addChild('lastmod', $lastmod);
        $url->addChild('changefreq', $freq);
        $url->addChild('priority', $priority);
    }

    /**
     * Dominio público del sitemap. Usa APP_URL cuando está bien definido y,
     * si no, el host real de la petición (que es lo que ve Google).
     */
    private function baseUrl(): string
    {
        $configurada = rtrim(trim((string) ($_ENV['APP_URL'] ?? '')), '/');

        if ($configurada !== ''
            && filter_var($configurada, FILTER_VALIDATE_URL) !== false
            && stripos($configurada, 'localhost') === false
        ) {
            return preg_replace('#^https?://www\.#i', 'https://', $configurada) ?? $configurada;
        }

        $host = (string) ($_SERVER['HTTP_HOST'] ?? 'alphalatam.click');
        $host = preg_replace('/[^A-Za-z0-9\.\-:]/', '', $host) ?: 'alphalatam.click';
        $host = preg_replace('/^www\./i', '', $host) ?: 'alphalatam.click';

        $https = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
            || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
            || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;

        return ($https ? 'https' : 'http') . '://' . $host;
    }
}

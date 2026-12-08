<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Database\Connection;

class FeedController
{
    public function index(): void
    {
        $posts = [];

        try {
            $posts = Connection::table('blog_posts')
                ->leftJoin('blog_categorias', 'blog_categorias.id', '=', 'blog_posts.categoria_id')
                ->select(
                    'blog_posts.*',
                    'blog_categorias.nombre as categoria_nombre'
                )
                ->where('blog_posts.status', 'publicado')
                ->whereNull('blog_posts.deleted_at')
                ->orderByDesc('blog_posts.published_at')
                ->limit(40)
                ->get();
        } catch (\Throwable $e) {
            $posts = [];
        }

        $site = url('/');
        $titulo = 'AlphaLatam — Periodismo de investigación, noticias y análisis';

        header('Content-Type: application/rss+xml; charset=utf-8');

        echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
        echo '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">', "\n";
        echo '  <channel>', "\n";
        echo '    <title>', $this->cdata($titulo), '</title>', "\n";
        echo '    <link>', $this->cdata($site), '</link>', "\n";
        echo '    <description>', $this->cdata('Investigaciones, noticias y análisis sobre Colombia y América Latina.'), '</description>', "\n";
        echo '    <language>es-CO</language>', "\n";
        echo '    <lastBuildDate>', date('r'), '</lastBuildDate>', "\n";
        echo '    <atom:link href="', $this->cdata(url('/feed')), '" rel="self" type="application/rss+xml" />', "\n";

        foreach ($posts as $post) {
            $enlace = url('/blog/post/' . $post->slug);
            $fecha = strtotime((string) ($post->published_at ?? 'now')) ?: time();
            $extracto = trim((string) ($post->extracto ?? ''));

            echo '    <item>', "\n";
            echo '      <title>', $this->cdata((string) $post->titulo), '</title>', "\n";
            echo '      <link>', $this->cdata($enlace), '</link>', "\n";
            echo '      <guid isPermaLink="true">', $this->cdata($enlace), '</guid>', "\n";
            echo '      <pubDate>', date('r', $fecha), '</pubDate>', "\n";
            if (!empty($post->categoria_nombre)) {
                echo '      <category>', $this->cdata((string) $post->categoria_nombre), '</category>', "\n";
            }
            if ($extracto !== '') {
                echo '      <description>', $this->cdata($extracto), '</description>', "\n";
            }
            echo '    </item>', "\n";
        }

        echo '  </channel>', "\n";
        echo '</rss>', "\n";
    }

    private function cdata(string $texto): string
    {
        return '<![CDATA[' . str_replace(']]>', ']]]]><![CDATA[>', $texto) . ']]>';
    }
}

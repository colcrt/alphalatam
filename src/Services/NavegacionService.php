<?php

declare(strict_types=1);

namespace App\Services;

use App\Database\Connection;

/**
 * Menú de categorías del sitio público.
 *
 * Usa las categorías reales de `blog_categorias`; si todavía no hay ninguna,
 * cae a los tipos de contenido para que la navegación nunca quede vacía.
 */
class NavegacionService
{
    private ?array $categorias = null;

    public function categorias(): array
    {
        if ($this->categorias !== null) {
            return $this->categorias;
        }

        $salida = [];

        try {
            $filas = Connection::table('blog_categorias')
                ->orderBy('nombre')
                ->get();

            foreach ($filas as $fila) {
                $salida[] = [
                    'nombre' => (string) $fila->nombre,
                    'url' => url('/categoria/' . $fila->slug),
                    'slug' => (string) $fila->slug,
                    'tipo' => null,
                ];
            }
        } catch (\Throwable $e) {
            $salida = [];
        }

        if ($salida === []) {
            $salida = [
                ['nombre' => 'Noticias', 'url' => url('/blog?tipo=noticia'), 'slug' => 'noticias', 'tipo' => 'noticia'],
                ['nombre' => 'Investigación', 'url' => url('/blog?tipo=investigacion'), 'slug' => 'investigacion', 'tipo' => 'investigacion'],
                ['nombre' => 'Opinión', 'url' => url('/blog?tipo=opinion'), 'slug' => 'opinion', 'tipo' => 'opinion'],
                ['nombre' => 'Redes', 'url' => url('/blog?tipo=redes_sociales'), 'slug' => 'redes', 'tipo' => 'redes_sociales'],
                ['nombre' => 'Últimas noticias', 'url' => url('/blog'), 'slug' => 'ultimas', 'tipo' => null],
            ];
        }

        return $this->categorias = $salida;
    }

    /**
     * Devuelve las categorías visibles en la barra principal.
     * Se limita a 8 para que el menú no se desborde.
     */
    public function menu(): array
    {
        return array_slice($this->categorias(), 0, 8);
    }
}

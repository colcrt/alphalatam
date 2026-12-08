<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Core\View;
use App\Services\BusquedaService;

class BuscadorController
{
    public function index(): void
    {
        $q = $_GET['q'] ?? '';
        $termino = is_string($q) ? trim($q) : '';
        $resultados = [];

        if ($termino !== '') {
            $resultados = (new BusquedaService())->buscarPosts($termino);
        }

        View::render('public.buscar.index', [
            'termino' => $termino,
            'resultados' => $resultados,
            'total' => count($resultados),
            'pageTitle' => $termino !== '' ? 'Buscar: ' . $termino . ' — AlphaLatam' : 'Buscar — AlphaLatam',
            'metaDescription' => 'Busca investigaciones, noticias y análisis en el archivo de AlphaLatam.',
        ]);
    }
}

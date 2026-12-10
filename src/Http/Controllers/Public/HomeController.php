<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Core\View;
use App\Services\PortadaService;

class HomeController
{
    public function index(): void
    {
        $datos = (new PortadaService())->datos();

        View::render('public.home', [
            'destacados' => $datos['destacados'],
            'ultimas' => $datos['ultimas'],
            'masLeidas' => $datos['masLeidas'],
            'editorial' => $datos['editorial'],
            'redes' => $datos['redes'],
            'redesUrl' => $datos['redesUrl'],
            'investigacion' => $datos['investigacion'],
            'interes' => $datos['interes'],
            'encuesta' => $datos['encuesta'],
            'reto' => $datos['reto'],
            'publicidad' => $datos['publicidad'],
        ]);
    }
}

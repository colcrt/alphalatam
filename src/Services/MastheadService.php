<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Database\Connection;

/**
 * Datos de la cabecera: fecha editorial, clima, mercados y cinta de última hora.
 * El clima intenta Open-Meteo con caché de 30 minutos y siempre cae a los
 * valores guardados en configuración si la API no responde.
 */
class MastheadService
{
    private const CACHE_TTL = 1800;

    public function datos(): array
    {
        try {
            $clima = $this->clima();
        } catch (\Throwable $e) {
            $clima = [];
        }

        try {
            $mercados = $this->mercados();
        } catch (\Throwable $e) {
            $mercados = [];
        }

        try {
            $ticker = $this->ticker();
        } catch (\Throwable $e) {
            $ticker = null;
        }

        return [
            'fecha' => fecha_larga_es(date('Y-m-d')),
            'clima' => $clima,
            'mercados' => $mercados,
            'ticker' => $ticker,
        ];
    }

    public function clima(): array
    {
        $ciudades = $this->ciudadesConfiguradas();
        $cache = $this->leerCache('clima');

        if (is_array($cache) && isset($cache['ts'], $cache['datos'])) {
            $ttl = (int) ($cache['ttl'] ?? self::CACHE_TTL);
            if ((time() - (int) $cache['ts']) < $ttl) {
                return $this->combinarClima($ciudades, (array) $cache['datos']);
            }
        }

        if ($this->puedeConsultarApi($ciudades)) {
            $remoto = $this->consultarOpenMeteo($ciudades);
            if ($remoto !== []) {
                $this->guardarCache('clima', $remoto);
                return $this->combinarClima($ciudades, $remoto);
            }

            // Evita reintentar en cada visita si la API está caída o bloqueada.
            $this->guardarCache('clima', [], 600);
        }

        return $this->combinarClima($ciudades, []);
    }

    public function mercados(): array
    {
        $guardados = $this->config()->obtener('mercados_indicadores');

        if (is_array($guardados) && $guardados !== []) {
            $salida = [];
            foreach ($guardados as $item) {
                if (!is_array($item) || empty($item['nombre'])) {
                    continue;
                }
                $salida[] = [
                    'nombre' => (string) $item['nombre'],
                    'valor' => (string) ($item['valor'] ?? ''),
                    'variacion' => (string) ($item['variacion'] ?? ''),
                    'direccion' => ($item['direccion'] ?? '') === 'down' ? 'down' : 'up',
                ];
            }
            if ($salida !== []) {
                return $salida;
            }
        }

        return [
            ['nombre' => 'WTI', 'valor' => 'US$ 71,32', 'variacion' => '+0,8 %', 'direccion' => 'up'],
            ['nombre' => 'USD/COP', 'valor' => '$ 4.012', 'variacion' => '−0,3 %', 'direccion' => 'down'],
        ];
    }

    public function ticker(): ?array
    {
        $texto = trim((string) $this->config()->obtener('ticker_texto', ''));
        $url = trim((string) $this->config()->obtener('ticker_url', ''));

        if ($texto !== '') {
            return ['titulo' => $texto, 'url' => $url !== '' ? $url : url('/blog')];
        }

        try {
            $post = Connection::table('blog_posts')
                ->where('status', 'publicado')
                ->whereNull('deleted_at')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->first();

            if ($post) {
                return [
                    'titulo' => (string) $post->titulo,
                    'url' => url('/blog/post/' . $post->slug),
                ];
            }
        } catch (\Throwable $e) {
            // Sin base de datos disponible: la cabecera sigue funcionando sin cinta.
        }

        return null;
    }

    /**
     * Redes sociales del sitio. Se configuran en el panel; si no hay nada,
     * quedan los enlaces vacíos para no romper las cabeceras.
     */
    public function redes(): array
    {
        $default = [
            'x' => '#',
            'facebook' => '#',
            'instagram' => '#',
            'youtube' => '#',
            'tiktok' => '#',
            'rss' => url('/feed'),
        ];

        try {
            $guardadas = $this->config()->obtener('redes_sociales');
        } catch (\Throwable $e) {
            return $default;
        }

        if (!is_array($guardadas)) {
            return $default;
        }

        $salida = $default;
        foreach ($default as $clave => $valor) {
            $nuevo = trim((string) ($guardadas[$clave] ?? ''));
            if ($nuevo !== '') {
                $salida[$clave] = $nuevo;
            }
        }

        return $salida;
    }

    public function limpiarCache(): void
    {
        $ruta = $this->rutaCache('clima');
        if (is_file($ruta)) {
            @unlink($ruta);
        }
    }

    private function config(): ConfiguracionService
    {
        return App::make(ConfiguracionService::class);
    }

    private function ciudadesConfiguradas(): array
    {
        $default = [
            ['ciudad' => 'Bogotá', 'temperatura' => 19, 'lat' => 4.711, 'lon' => -74.072],
            ['ciudad' => 'Medellín', 'temperatura' => 24, 'lat' => 6.244, 'lon' => -75.581],
            ['ciudad' => 'Cali', 'temperatura' => 26, 'lat' => 3.451, 'lon' => -76.532],
            ['ciudad' => 'Cartagena', 'temperatura' => 30, 'lat' => 10.391, 'lon' => -75.479],
        ];

        $guardadas = $this->config()->obtener('clima_ciudades');
        if (!is_array($guardadas) || $guardadas === []) {
            return $default;
        }

        $salida = [];
        foreach ($guardadas as $item) {
            if (!is_array($item) || empty($item['ciudad'])) {
                continue;
            }
            $salida[] = [
                'ciudad' => (string) $item['ciudad'],
                'temperatura' => (int) ($item['temperatura'] ?? 0),
                'lat' => isset($item['lat']) ? (float) $item['lat'] : null,
                'lon' => isset($item['lon']) ? (float) $item['lon'] : null,
            ];
        }

        return $salida !== [] ? $salida : $default;
    }

    private function puedeConsultarApi(array $ciudades): bool
    {
        if (($this->config()->obtener('clima_api_activa', true)) === false) {
            return false;
        }

        foreach ($ciudades as $ciudad) {
            if ($ciudad['lat'] === null || $ciudad['lon'] === null) {
                return false;
            }
        }

        return $ciudades !== [] && ini_get('allow_url_fopen');
    }

    private function consultarOpenMeteo(array $ciudades): array
    {
        $lat = implode(',', array_map(static fn(array $c): string => (string) $c['lat'], $ciudades));
        $lon = implode(',', array_map(static fn(array $c): string => (string) $c['lon'], $ciudades));
        $url = 'https://api.open-meteo.com/v1/forecast?latitude=' . rawurlencode($lat)
            . '&longitude=' . rawurlencode($lon)
            . '&current=temperature_2m&timezone=America%2FBogota';

        $contexto = stream_context_create([
            'http' => [
                'timeout' => 3,
                'user_agent' => 'AlphaLatam/1.0 (+' . url('/') . ')',
                'ignore_errors' => true,
            ],
        ]);

        try {
            $respuesta = @file_get_contents($url, false, $contexto);
        } catch (\Throwable $e) {
            return [];
        }

        if (!is_string($respuesta) || $respuesta === '') {
            return [];
        }

        $json = json_decode($respuesta, true);
        if (!is_array($json)) {
            return [];
        }

        $bloques = isset($json[0]) ? $json : [$json];
        $salida = [];

        foreach ($bloques as $i => $bloque) {
            $temperatura = $bloque['current']['temperature_2m'] ?? null;
            if ($temperatura === null) {
                continue;
            }
            $salida[$i] = (int) round((float) $temperatura);
        }

        return $salida;
    }

    private function combinarClima(array $ciudades, array $temperaturas): array
    {
        $salida = [];
        foreach ($ciudades as $i => $ciudad) {
            $salida[] = [
                'ciudad' => $ciudad['ciudad'],
                'temperatura' => $temperaturas[$i] ?? ($ciudad['temperatura'] ?: null),
            ];
        }

        return $salida;
    }

    private function rutaCache(string $nombre): string
    {
        return storage_path('cache/' . $nombre . '.json');
    }

    private function leerCache(string $nombre): ?array
    {
        $ruta = $this->rutaCache($nombre);
        if (!is_file($ruta)) {
            return null;
        }

        $contenido = @file_get_contents($ruta);
        if (!is_string($contenido) || $contenido === '') {
            return null;
        }

        $json = json_decode($contenido, true);
        return is_array($json) ? $json : null;
    }

    private function guardarCache(string $nombre, array $datos, ?int $ttl = null): void
    {
        $ruta = $this->rutaCache($nombre);
        $directorio = dirname($ruta);

        if (!is_dir($directorio)) {
            @mkdir($directorio, 0775, true);
        }

        $payload = ['ts' => time(), 'ttl' => $ttl ?? self::CACHE_TTL, 'datos' => $datos];
        @file_put_contents($ruta, json_encode($payload, JSON_UNESCAPED_UNICODE), LOCK_EX);
    }
}

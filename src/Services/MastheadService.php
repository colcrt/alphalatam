<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use App\Database\Connection;

/**
 * Datos de la cabecera: fecha editorial, clima, mercados y cinta de última hora.
 * El clima se consulta a Open-Meteo y los pares de divisas a AwesomeAPI; ambos
 * guardan caché de 8 horas, es decir, como máximo tres actualizaciones al día.
 * Si las APIs no responden se usan los últimos valores conocidos o los
 * configurados en el panel.
 */
class MastheadService
{
    private const CACHE_TTL = 28800;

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

            // Si la API falla se mantienen las últimas temperaturas conocidas
            // y se reintenta en 30 minutos; sin caché previa, en una hora.
            if (is_array($cache) && !empty($cache['datos'])) {
                $this->guardarCache('clima', (array) $cache['datos'], 1800);
                return $this->combinarClima($ciudades, (array) $cache['datos']);
            }

            $this->guardarCache('clima', [], 3600);
        }

        return $this->combinarClima($ciudades, []);
    }

    /**
     * Indicadores de mercado. Los pares de divisas (USD/COP, USD/MXN…) se
     * consultan a AwesomeAPI y se guardan en caché 8 horas: como máximo tres
     * actualizaciones al día. Los indicadores que no son pares de divisas
     * (por ejemplo WTI) conservan el valor configurado en el panel.
     */
    public function mercados(): array
    {
        $items = $this->mercadosConfigurados();

        $cache = $this->leerCache('mercados');
        if (is_array($cache) && isset($cache['ts'], $cache['datos'])) {
            $ttl = (int) ($cache['ttl'] ?? self::CACHE_TTL);
            if ((time() - (int) $cache['ts']) < $ttl) {
                return $this->combinarMercados($items, (array) $cache['datos']);
            }
        }

        $pares = [];
        foreach ($items as $item) {
            if ($item['par'] !== null) {
                $pares[$item['par']] = $item['par'];
            }
        }

        if ($pares !== [] && $this->puedeConsultarRemoto()) {
            $remoto = $this->consultarAwesomeApi(array_values($pares));
            if ($remoto !== []) {
                $this->guardarCache('mercados', $remoto);
                return $this->combinarMercados($items, $remoto);
            }

            // La API falló: se conserva la última cotización conocida y se
            // reintenta en 30 minutos (las actualizaciones exitosas siguen
            // limitadas a tres al día).
            if (is_array($cache) && !empty($cache['datos']) && is_array($cache['datos'])) {
                $this->guardarCache('mercados', (array) $cache['datos'], 1800);
                return $this->combinarMercados($items, (array) $cache['datos']);
            }

            $this->guardarCache('mercados', [], 1800);
        }

        return $this->combinarMercados($items, []);
    }

    private function mercadosConfigurados(): array
    {
        $default = [
            ['nombre' => 'USD/COP', 'valor' => '', 'variacion' => '', 'direccion' => 'up', 'par' => 'USD-COP'],
            ['nombre' => 'USD/MXN', 'valor' => '', 'variacion' => '', 'direccion' => 'up', 'par' => 'USD-MXN'],
            ['nombre' => 'USD/BRL', 'valor' => '', 'variacion' => '', 'direccion' => 'up', 'par' => 'USD-BRL'],
            ['nombre' => 'USD/CLP', 'valor' => '', 'variacion' => '', 'direccion' => 'up', 'par' => 'USD-CLP'],
        ];

        try {
            $guardados = $this->config()->obtener('mercados_indicadores');
        } catch (\Throwable $e) {
            return $default;
        }

        if (!is_array($guardados) || $guardados === []) {
            return $default;
        }

        $salida = [];
        foreach ($guardados as $item) {
            if (!is_array($item)) {
                continue;
            }
            $nombre = trim((string) ($item['nombre'] ?? ''));
            if ($nombre === '') {
                continue;
            }
            $salida[] = [
                'nombre' => $nombre,
                'valor' => (string) ($item['valor'] ?? ''),
                'variacion' => (string) ($item['variacion'] ?? ''),
                'direccion' => ($item['direccion'] ?? '') === 'down' ? 'down' : 'up',
                'par' => $this->parDesdeNombre($nombre),
            ];
        }

        return $salida !== [] ? $salida : $default;
    }

    private function combinarMercados(array $items, array $remoto): array
    {
        $salida = [];
        foreach ($items as $item) {
            $dato = $item['par'] !== null && isset($remoto[$item['par']]) && is_array($remoto[$item['par']])
                ? $remoto[$item['par']]
                : null;

            $valor = (string) ($dato['valor'] ?? $item['valor']);
            $variacion = (string) ($dato['variacion'] ?? $item['variacion']);

            $salida[] = [
                'nombre' => $item['nombre'],
                'valor' => $valor !== '' ? $valor : '—',
                'variacion' => $variacion,
                'direccion' => $dato['direccion'] ?? $item['direccion'],
            ];
        }

        return $salida;
    }

    private function consultarAwesomeApi(array $pares): array
    {
        $validos = [];
        foreach ($pares as $par) {
            if (preg_match('/^[A-Z]{3}-[A-Z]{3}$/', $par) === 1) {
                $validos[] = $par;
            }
        }

        if ($validos === []) {
            return [];
        }

        $respuesta = $this->obtenerRespuesta(
            'https://economia.awesomeapi.com.br/json/last/' . implode(',', $validos)
        );
        if ($respuesta === null) {
            return [];
        }

        $json = json_decode($respuesta, true);
        if (!is_array($json)) {
            return [];
        }

        $salida = [];
        foreach ($validos as $par) {
            $dato = $json[str_replace('-', '', $par)] ?? null;
            if (!is_array($dato) || !is_numeric($dato['bid'] ?? null)) {
                continue;
            }

            $destino = strtoupper((string) ($dato['codein'] ?? substr($par, -3)));
            $decimales = in_array($destino, ['CLP', 'COP', 'PYG'], true) ? 0 : 2;
            $pct = is_numeric($dato['pctChange'] ?? null) ? (float) $dato['pctChange'] : 0.0;

            $salida[$par] = [
                'valor' => $this->simboloMoneda($destino) . number_format((float) $dato['bid'], $decimales, ',', '.'),
                'variacion' => ($pct < 0 ? '−' : '+') . number_format(abs($pct), 2, ',', '.') . ' %',
                'direccion' => $pct < 0 ? 'down' : 'up',
            ];
        }

        return $salida;
    }

    private function simboloMoneda(string $codigo): string
    {
        return match ($codigo) {
            'BRL' => 'R$ ',
            'PEN' => 'S/ ',
            'BOB' => 'Bs ',
            'PYG' => 'Gs. ',
            'UYU' => '$U ',
            'VES' => 'Bs. ',
            'USD' => 'US$ ',
            default => '$ ',
        };
    }

    private function parDesdeNombre(string $nombre): ?string
    {
        $limpio = strtoupper($nombre);
        $limpio = preg_replace('/[^A-Z\/\-]/', '', $limpio) ?? '';
        $limpio = str_replace('/', '-', $limpio);

        if (preg_match('/^[A-Z]{3}-[A-Z]{3}$/', $limpio) === 1) {
            return $limpio;
        }
        if (preg_match('/^[A-Z]{6}$/', $limpio) === 1) {
            return substr($limpio, 0, 3) . '-' . substr($limpio, 3, 3);
        }

        return null;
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
        foreach (['clima', 'mercados'] as $nombre) {
            $ruta = $this->rutaCache($nombre);
            if (is_file($ruta)) {
                @unlink($ruta);
            }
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

        return $ciudades !== [] && $this->puedeConsultarRemoto();
    }

    private function puedeConsultarRemoto(): bool
    {
        return function_exists('curl_init') || (bool) ini_get('allow_url_fopen');
    }

    /**
     * GET simple con cURL y, si no está disponible o falla, con file_get_contents.
     */
    private function obtenerRespuesta(string $url): ?string
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            if ($ch !== false) {
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_CONNECTTIMEOUT => 3,
                    CURLOPT_TIMEOUT => 5,
                    CURLOPT_USERAGENT => 'AlphaLatam/1.0 (+' . url('/') . ')',
                ]);
                $respuesta = curl_exec($ch);
                $estado = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if (is_string($respuesta) && $respuesta !== '' && $estado >= 200 && $estado < 300) {
                    return $respuesta;
                }
            }
        }

        if (!ini_get('allow_url_fopen')) {
            return null;
        }

        $contexto = stream_context_create([
            'http' => [
                'timeout' => 4,
                'user_agent' => 'AlphaLatam/1.0 (+' . url('/') . ')',
                'ignore_errors' => true,
            ],
        ]);

        try {
            $respuesta = @file_get_contents($url, false, $contexto);
        } catch (\Throwable $e) {
            return null;
        }

        return is_string($respuesta) && $respuesta !== '' ? $respuesta : null;
    }

    private function consultarOpenMeteo(array $ciudades): array
    {
        $lat = implode(',', array_map(static fn(array $c): string => (string) $c['lat'], $ciudades));
        $lon = implode(',', array_map(static fn(array $c): string => (string) $c['lon'], $ciudades));
        $url = 'https://api.open-meteo.com/v1/forecast?latitude=' . rawurlencode($lat)
            . '&longitude=' . rawurlencode($lon)
            . '&current=temperature_2m&timezone=America%2FBogota';

        $respuesta = $this->obtenerRespuesta($url);
        if ($respuesta === null) {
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

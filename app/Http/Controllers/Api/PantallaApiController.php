<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pantalla;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PantallaApiController extends Controller
{
    /**
     * URL de les notícies de la web del centre.
     */
    private const WEB_URL = 'https://agora.xtec.cat/ies-mollerussa/wp-json/wp/v2/posts?per_page=5&_embed';

    /**
     * GET /api/pantalles
     * Retorna totes les pantalles actives.
     */
    public function index()
    {
        $pantalles = Pantalla::where('activa', true)
            ->withCount('diapositives')
            ->get();

        return response()->json([
            'status' => 'ok',
            'data' => $pantalles,
        ]);
    }

    /**
     * GET /api/pantalles/{id}
     * Retorna el detall d'una pantalla.
     */
    public function show($id)
    {
        $pantalla = Pantalla::with(['diapositives' => function ($query) {
            $query->where('activa', true)->orderBy('ordre');
        }])->find($id);

        if (!$pantalla) {
            return response()->json([
                'status' => 'error',
                'missatge' => 'Pantalla no trobada',
            ], 404);
        }

        return response()->json([
            'status' => 'ok',
            'data' => $pantalla,
        ]);
    }

    /**
     * GET /api/pantalles/{id}/diapositives
     * Retorna el contingut consolidat (manual + web) d'una pantalla.
     * 
     * Lògica:
     * 1. Si la pantalla està bloquejada → status 'bloquejada'
     * 2. Si hi ha diapositives fixades → NOMÉS les fixades
     * 3. Si no → combinar manuals + notícies web segons ordre_contingut
     */
    public function diapositives($id)
    {
        $pantalla = Pantalla::find($id);

        if (!$pantalla) {
            return response()->json([
                'status' => 'error',
                'missatge' => 'Pantalla no trobada',
            ], 404);
        }

        // 1. Pantalla bloquejada
        if ($pantalla->bloquejada) {
            return response()->json([
                'status' => 'bloquejada',
                'missatge' => 'Aquesta pantalla està fora de servei',
                'pantalla' => $pantalla->nom,
                'data' => [],
            ]);
        }

        // 2. Comprovar si hi ha diapositives fixades
        $fixades = $pantalla->diapositives()
            ->where('activa', true)
            ->where('fixada', true)
            ->orderBy('ordre')
            ->get();

        if ($fixades->count() > 0) {
            return response()->json([
                'status' => 'ok',
                'pantalla' => $pantalla->nom,
                'mode' => 'fixades',
                'data' => $this->formatDiapositives($fixades),
            ]);
        }

        // 3. Combinar contingut manual + notícies web
        $manuals = $pantalla->diapositives()
            ->where('activa', true)
            ->orderBy('ordre')
            ->get();

        $manualsFormatted = $this->formatDiapositives($manuals);

        // Obtenir notícies de la web del centre
        $webSlides = $this->obtenirNoticiesWeb();

        // Combinar segons ordre_contingut de la pantalla
        if ($pantalla->ordre_contingut === 'manual_primer') {
            $consolidated = array_merge($manualsFormatted, $webSlides);
        } else {
            $consolidated = array_merge($webSlides, $manualsFormatted);
        }

        return response()->json([
            'status' => 'ok',
            'pantalla' => $pantalla->nom,
            'mode' => 'normal',
            'ordre_contingut' => $pantalla->ordre_contingut,
            'data' => $consolidated,
        ]);
    }

    /**
     * Formatar les diapositives de la BD al format esperat pel visor.
     */
    private function formatDiapositives($diapositives)
    {
        return $diapositives->map(function ($d) {
            return [
                'id' => $d->id,
                'titol' => $d->titol,
                'contingut' => $d->contingut ?? '',
                'imatge_url' => $d->imatge_url,
                'tipus' => $d->tipus,
                'ordre' => $d->ordre,
                'duracio' => $d->duracio,
                'fixada' => $d->fixada,
                'font' => 'manual',
            ];
        })->toArray();
    }

    /**
     * Obtenir les últimes notícies de la web del centre via HTTP.
     * Retorna un array de diapositives virtuals generades des de l'API WordPress.
     */
    private function obtenirNoticiesWeb()
    {
        try {
            $response = Http::timeout(5)->get(self::WEB_URL);

            if (!$response->successful()) {
                Log::warning('No s\'ha pogut obtenir les notícies de la web del centre.');
                return [];
            }

            $posts = $response->json();

            if (!is_array($posts)) {
                return [];
            }

            $slides = [];
            foreach ($posts as $index => $post) {
                $title = $post['title']['rendered'] ?? 'Sense títol';
                $excerpt = $post['excerpt']['rendered'] ?? '';
                // Netejar HTML de l'excerpt
                $cleanExcerpt = strip_tags($excerpt);
                $cleanExcerpt = mb_substr(trim($cleanExcerpt), 0, 200);

                // Obtenir imatge destacada des de _embedded
                $imgUrl = null;
                if (isset($post['_embedded']['wp:featuredmedia'][0])) {
                    $media = $post['_embedded']['wp:featuredmedia'][0];
                    if (isset($media['media_details']['sizes']['medium']['source_url'])) {
                        $imgUrl = $media['media_details']['sizes']['medium']['source_url'];
                    } elseif (isset($media['source_url'])) {
                        $imgUrl = $media['source_url'];
                    }
                }

                // Obtenir la data de publicació
                $date = isset($post['date']) ? date('d/m/Y', strtotime($post['date'])) : '';

                $slides[] = [
                    'id' => 'web_' . ($post['id'] ?? $index),
                    'titol' => html_entity_decode($title, ENT_QUOTES, 'UTF-8'),
                    'contingut' => '<div class="web-news-item">'
                        . '<p class="news-date">📅 ' . $date . '</p>'
                        . '<p>' . htmlspecialchars($cleanExcerpt) . '</p>'
                        . '</div>',
                    'imatge_url' => $imgUrl,
                    'tipus' => 'web',
                    'ordre' => $index,
                    'duracio' => 10,
                    'fixada' => false,
                    'font' => 'web_centre',
                ];
            }

            return $slides;
        } catch (\Exception $e) {
            Log::error('Error obtenint notícies de la web: ' . $e->getMessage());
            return [];
        }
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Diapositiva;

class DiapositivaApiController extends Controller
{
    /**
     * GET /api/diapositives
     * Retorna totes les diapositives actives.
     */
    public function index()
    {
        $diapositives = Diapositiva::where('activa', true)
            ->with('pantalla:id,nom')
            ->orderBy('pantalla_id')
            ->orderBy('ordre')
            ->get();

        return response()->json([
            'status' => 'ok',
            'data' => $diapositives,
        ]);
    }

    /**
     * GET /api/diapositives/{id}
     * Retorna el detall d'una diapositiva.
     */
    public function show($id)
    {
        $diapositiva = Diapositiva::with('pantalla:id,nom')->find($id);

        if (!$diapositiva) {
            return response()->json([
                'status' => 'error',
                'missatge' => 'Diapositiva no trobada',
            ], 404);
        }

        return response()->json([
            'status' => 'ok',
            'data' => $diapositiva,
        ]);
    }
}

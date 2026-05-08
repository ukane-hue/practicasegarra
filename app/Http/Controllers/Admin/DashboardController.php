<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pantalla;
use App\Models\Diapositiva;

class DashboardController extends Controller
{
    /**
     * Dashboard principal de l'administració.
     */
    public function index()
    {
        $totalPantalles = Pantalla::count();
        $pantallesActives = Pantalla::where('activa', true)->count();
        $pantallesBloquejades = Pantalla::where('bloquejada', true)->count();
        $totalDiapositives = Diapositiva::count();
        $diapositivesActives = Diapositiva::where('activa', true)->count();
        $pantalles = Pantalla::withCount('diapositives')->get();

        return view('admin.dashboard', compact(
            'totalPantalles',
            'pantallesActives',
            'pantallesBloquejades',
            'totalDiapositives',
            'diapositivesActives',
            'pantalles'
        ));
    }
}

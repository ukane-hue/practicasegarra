<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pantalla;
use Illuminate\Http\Request;

class PantallaController extends Controller
{
    /**
     * Llistat de pantalles.
     */
    public function index()
    {
        $pantalles = Pantalla::withCount('diapositives')->orderBy('nom')->get();
        return view('admin.pantalles.index', compact('pantalles'));
    }

    /**
     * Formulari per crear una nova pantalla.
     */
    public function create()
    {
        return view('admin.pantalles.form', ['pantalla' => null]);
    }

    /**
     * Desa una nova pantalla.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'ubicacio' => 'required|string|max:255',
            'descripcio' => 'nullable|string',
            'ordre_contingut' => 'required|in:manual_primer,web_primer',
        ]);

        Pantalla::create([
            'nom' => $request->nom,
            'ubicacio' => $request->ubicacio,
            'descripcio' => $request->descripcio,
            'activa' => $request->has('activa'),
            'bloquejada' => $request->has('bloquejada'),
            'ordre_contingut' => $request->ordre_contingut,
        ]);

        return redirect()->route('admin.pantalles.index')
            ->with('success', 'Pantalla creada correctament.');
    }

    /**
     * Formulari per editar una pantalla.
     */
    public function edit($id)
    {
        $pantalla = Pantalla::findOrFail($id);
        return view('admin.pantalles.form', compact('pantalla'));
    }

    /**
     * Actualitza una pantalla.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'ubicacio' => 'required|string|max:255',
            'descripcio' => 'nullable|string',
            'ordre_contingut' => 'required|in:manual_primer,web_primer',
        ]);

        $pantalla = Pantalla::findOrFail($id);
        $pantalla->update([
            'nom' => $request->nom,
            'ubicacio' => $request->ubicacio,
            'descripcio' => $request->descripcio,
            'activa' => $request->has('activa'),
            'bloquejada' => $request->has('bloquejada'),
            'ordre_contingut' => $request->ordre_contingut,
        ]);

        return redirect()->route('admin.pantalles.index')
            ->with('success', 'Pantalla actualitzada correctament.');
    }

    /**
     * Elimina una pantalla.
     */
    public function destroy($id)
    {
        $pantalla = Pantalla::findOrFail($id);
        $pantalla->delete();

        return redirect()->route('admin.pantalles.index')
            ->with('success', 'Pantalla eliminada correctament.');
    }

    /**
     * Alterna l'estat de bloqueig d'una pantalla.
     */
    public function toggleBloqueig($id)
    {
        $pantalla = Pantalla::findOrFail($id);
        $pantalla->bloquejada = !$pantalla->bloquejada;
        $pantalla->save();

        $estat = $pantalla->bloquejada ? 'bloquejada' : 'desbloquejada';
        return redirect()->route('admin.pantalles.index')
            ->with('success', "Pantalla {$estat} correctament.");
    }

    /**
     * Alterna l'estat actiu d'una pantalla.
     */
    public function toggleActiva($id)
    {
        $pantalla = Pantalla::findOrFail($id);
        $pantalla->activa = !$pantalla->activa;
        $pantalla->save();

        $estat = $pantalla->activa ? 'activada' : 'desactivada';
        return redirect()->route('admin.pantalles.index')
            ->with('success', "Pantalla {$estat} correctament.");
    }
}

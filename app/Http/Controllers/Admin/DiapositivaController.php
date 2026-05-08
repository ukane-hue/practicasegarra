<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diapositiva;
use App\Models\Pantalla;
use Illuminate\Http\Request;

class DiapositivaController extends Controller
{
    /**
     * Llistat de diapositives d'una pantalla.
     */
    public function index($pantallaId)
    {
        $pantalla = Pantalla::findOrFail($pantallaId);
        $diapositives = $pantalla->diapositives()->orderBy('ordre')->get();
        return view('admin.diapositives.index', compact('pantalla', 'diapositives'));
    }

    /**
     * Formulari per crear una nova diapositiva.
     */
    public function create($pantallaId)
    {
        $pantalla = Pantalla::findOrFail($pantallaId);
        return view('admin.diapositives.form', [
            'pantalla' => $pantalla,
            'diapositiva' => null,
        ]);
    }

    /**
     * Desa una nova diapositiva.
     */
    public function store(Request $request, $pantallaId)
    {
        $pantalla = Pantalla::findOrFail($pantallaId);

        $request->validate([
            'titol' => 'required|string|max:255',
            'contingut' => 'nullable|string',
            'imatge_url' => 'nullable|url|max:500',
            'tipus' => 'required|in:manual,rss,api',
            'font_url' => 'nullable|url|max:500',
            'ordre' => 'required|integer|min:0',
            'duracio' => 'required|integer|min:1|max:120',
        ]);

        $pantalla->diapositives()->create([
            'titol' => $request->titol,
            'contingut' => $request->contingut,
            'imatge_url' => $request->imatge_url,
            'tipus' => $request->tipus,
            'font_url' => $request->font_url,
            'ordre' => $request->ordre,
            'duracio' => $request->duracio,
            'activa' => $request->has('activa'),
            'fixada' => $request->has('fixada'),
        ]);

        return redirect()->route('admin.pantalles.diapositives.index', $pantallaId)
            ->with('success', 'Diapositiva creada correctament.');
    }

    /**
     * Formulari per editar una diapositiva.
     */
    public function edit($pantallaId, $id)
    {
        $pantalla = Pantalla::findOrFail($pantallaId);
        $diapositiva = Diapositiva::findOrFail($id);
        return view('admin.diapositives.form', compact('pantalla', 'diapositiva'));
    }

    /**
     * Actualitza una diapositiva.
     */
    public function update(Request $request, $pantallaId, $id)
    {
        $request->validate([
            'titol' => 'required|string|max:255',
            'contingut' => 'nullable|string',
            'imatge_url' => 'nullable|url|max:500',
            'tipus' => 'required|in:manual,rss,api',
            'font_url' => 'nullable|url|max:500',
            'ordre' => 'required|integer|min:0',
            'duracio' => 'required|integer|min:1|max:120',
        ]);

        $diapositiva = Diapositiva::findOrFail($id);
        $diapositiva->update([
            'titol' => $request->titol,
            'contingut' => $request->contingut,
            'imatge_url' => $request->imatge_url,
            'tipus' => $request->tipus,
            'font_url' => $request->font_url,
            'ordre' => $request->ordre,
            'duracio' => $request->duracio,
            'activa' => $request->has('activa'),
            'fixada' => $request->has('fixada'),
        ]);

        return redirect()->route('admin.pantalles.diapositives.index', $pantallaId)
            ->with('success', 'Diapositiva actualitzada correctament.');
    }

    /**
     * Elimina una diapositiva.
     */
    public function destroy($pantallaId, $id)
    {
        $diapositiva = Diapositiva::findOrFail($id);
        $diapositiva->delete();

        return redirect()->route('admin.pantalles.diapositives.index', $pantallaId)
            ->with('success', 'Diapositiva eliminada correctament.');
    }

    /**
     * Alterna l'estat actiu d'una diapositiva.
     */
    public function toggleActiva($pantallaId, $id)
    {
        $diapositiva = Diapositiva::findOrFail($id);
        $diapositiva->activa = !$diapositiva->activa;
        $diapositiva->save();

        $estat = $diapositiva->activa ? 'activada' : 'desactivada';
        return redirect()->route('admin.pantalles.diapositives.index', $pantallaId)
            ->with('success', "Diapositiva {$estat} correctament.");
    }

    /**
     * Alterna l'estat fixat (pin) d'una diapositiva.
     */
    public function toggleFixada($pantallaId, $id)
    {
        $diapositiva = Diapositiva::findOrFail($id);
        $diapositiva->fixada = !$diapositiva->fixada;
        $diapositiva->save();

        $estat = $diapositiva->fixada ? 'fixada 📌' : 'desfixada';
        return redirect()->route('admin.pantalles.diapositives.index', $pantallaId)
            ->with('success', "Diapositiva {$estat} correctament.");
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Llibre;

class LlibreController extends Controller
{
    public function index()
    {
        $llibres = Llibre::all();
        return response()->json($llibres);
    }

    public function show($id)
    {
        $llibre = Llibre::find($id);
        return response()->json($llibre);
    }

    public function store()
    {
        $llibre = new Llibre();
        $llibre->titol = 'El Petit Príncep';
        $llibre->autor = 'Antoine de Saint-Exupéry';
        $llibre->any_publicacio = 1943;
        $llibre->genere = 'Ficció';
        $llibre->preu = 15.50;
        $llibre->stock = 100;
        $llibre->disponible = true;
        $llibre->save();

        return response()->json($llibre);
    }

    public function update($id)
    {
        $llibre = Llibre::find($id);
        if ($llibre) {
            $llibre->preu = 20.00;
            $llibre->stock = 80;
            $llibre->save();
        }

        return response()->json($llibre);
    }

    public function destroy($id)
    {
        $llibre = Llibre::find($id);
        if ($llibre) {
            $llibre->delete();
        }

        return response()->json(['missatge' => 'Llibre eliminat correctament']);
    }

    public function disponibles()
    {
        $llibres = Llibre::where('disponible', true)->get();
        return response()->json($llibres);
    }

    public function ordenats()
    {
        $llibres = Llibre::orderBy('any_publicacio', 'asc')->get();
        return response()->json($llibres);
    }
}

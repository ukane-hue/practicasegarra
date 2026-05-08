<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DadesController extends Controller
{
    public function ping()
    {
        return "pong";
    }

    public function perfil()
    {
        $dadesUsuari = [
            'nom' => 'Usman',
            'cognom' => 'Kane',
            'curs' => 'M7'
        ];

        return view('usuari.perfil' , compact('dadesUsuari'));

    
    }
}

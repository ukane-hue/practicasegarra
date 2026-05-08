<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculadoraController extends Controller
{
    public function operar($tipus, $a, $b)
    {
        if ($tipus === 'suma') {
            $resultat = $a + $b;
        } elseif ($tipus === 'resta') {
            $resultat = $a - $b;
        } elseif ($tipus === 'multiplicacio') {
            $resultat = $a * $b;
        } elseif ($tipus === 'divisio') {
            $resultat = ($b != 0) ? $a / $b : 'Error: divisió per zero';
        } else {
            $resultat = 'Operació no suportada';
        }

        return view('calculadora.resultat ' , compact('tipus','resultat'));

    }
}
        

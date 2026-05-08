<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = [
            [
                'titol' => 'Introducció a Laravel',
                'autor' => 'Usman Kane',
                'data'  => '10/04/2026',
            ],
            [
                'titol' => 'Blade i Layouts: el motor de plantilles',
                'autor' => 'Ada Lovelace',
                'data'  => '11/04/2026',
            ],
            [
                'titol' => 'Eloquent ORM: models i relacions',
                'autor' => 'Alan Turing',
                'data'  => '12/04/2026',
            ],
            [
                'titol' => 'API REST amb Laravel',
                'autor' => 'Grace Hopper',
                'data'  => '13/04/2026',
            ],
        ];

        return view('welcome', ['articles' => $articles]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return "Estàs veient el detall de l'article amb ID: " . $id;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

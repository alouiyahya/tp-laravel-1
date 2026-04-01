<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecommandationController extends Controller
{
    public function form() {
        return view('films.form');
    }

    // Recevoir les données du formulaire
    public function save(Request $request) {
        $nomFilm = $request->input('titre');
        
        return view('films.confirm', ['film' => $nomFilm]);
    }
}

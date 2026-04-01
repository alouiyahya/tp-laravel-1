<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FilmController extends Controller
{
    // Data statique b-hal li f l-PDF
    private function getFilms()
    {
        return [
            1 => ['id' => 1, 'titre' => 'Intouchables', 'categorie' => 'comédie', 'annee' => 2011, 'resume' => 'Une amitié improbable entre deux hommes.'],
            2 => ['id' => 2, 'titre' => 'Le Roi Lion', 'categorie' => 'animation', 'annee' => 1994, 'resume' => 'L\'histoire de Simba et de son destin.'],
            3 => ['id' => 3, 'titre' => 'Inception', 'categorie' => 'science-fiction', 'annee' => 2010, 'resume' => 'Une mission dans les rêves.'],
        ];
    }

    public function index()
    {
        $films = $this->getFilms();
        return view('films.index', compact('films'));
    }

    public function show($id)
    {
        $films = $this->getFilms();
        
        if (!isset($films[$id])) {
            return view('films.not-found');
        }

        $film = $films[$id];
        return view('films.show', compact('film'));
    }

    public function search(Request $request)
    {
        $categorieRecherchee = $request->input('categorie');

    // 2. كنجيبو كاع الأفلام اللي عندنا
    $allFilms = $this->getFilms();

    // 3. كنفيلتريو الأفلام اللي عندهم نفس الصنف
    $filmsFiltres = array_filter($allFilms, function($film) use ($categorieRecherchee) {
        // كنردوا كلشي "Minuscule" باش ما يوقعش مشكل في الحروف الكبيرة
        return strtolower($film['categorie']) === strtolower($categorieRecherchee);
    });

    // 4. كنصيفطو النتيجة لواحد الـ View جديدة
    return view('films.search', [
        'films' => $filmsFiltres,
        'search' => $categorieRecherchee
    ]);
    }
}
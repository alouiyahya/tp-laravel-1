@extends('layouts.app')

@section('content')
    <h1>Liste des Films</h1>
    
    <form action="/films/recherche" method="GET" style="display: flex; gap: 10px;">
        <input type="text" name="categorie" placeholder="Rechercher par catégorie...">
        <button type="submit" class="btn">Chercher</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($films as $film)
            <tr>
                <td>{{ $film['titre'] }}</td>
                <td>{{ $film['categorie'] }}</td>
                <td><a href="/films/{{ $film['id'] }}" style="color: var(--secondary);">Détails</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
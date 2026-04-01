@extends('layouts.app')

@section('content')
    <h1>Recommander un Film</h1>
    <p>Vous avez un film coup de cœur qui ne figure pas dans notre liste ? Partagez-le avec nous !</p>

    <form action="/recommandation/envoyer" method="POST" style="margin-top: 20px;">
        @csrf
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold;">Titre du film :</label>
            <input type="text" name="titre" placeholder="Ex: Interstellar" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold;">Pourquoi ce film ?</label>
            <textarea name="description" rows="4" placeholder="Dites-nous ce qui vous a plu..."></textarea>
        </div>

        <button type="submit" class="btn">Envoyer ma recommandation</button>
    </form>

    <div style="margin-top: 20px;">
        <a href="/films" style="color: var(--secondary);">← Retourner à la liste</a>
    </div>
@endsection
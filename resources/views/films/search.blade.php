
<h1>Résultats pour la catégorie : "{{ $search }}"</h1>

@if(count($films) > 0)
    <ul>
        @foreach($films as $film)
            <li>{{ $film['titre'] }} ({{ $film['annee'] }})</li>
        @endforeach
    </ul>
@else
    <p style="color: orange;">Aucun film trouvé في هاد الصنف.</p>
@endif

<a href="/films">Retour à la liste complète</a>

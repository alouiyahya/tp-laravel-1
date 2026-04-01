
<!DOCTYPE html>
<html>
<head>
    <title>Détail du film</title>
</head>
<body>
    <h1>{{ $film['titre'] }} ({{ $film['annee'] }})</h1>
    <p><strong>Catégorie:</strong> {{ $film['categorie'] }}</p>
    <p><strong>Résumé:</strong> {{ $film['resume'] }}</p>
    
    <hr>
    <a href="/films">← Retour à la liste</a>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annuaire de Films</title>
    <style>
        :root { --primary: #2c3e50; --secondary: #3498db; --light: #ecf0f1; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background: #f9f9f9; color: #333; }
        nav { background: var(--primary); padding: 1rem; text-align: center; }
        nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
        nav a:hover { color: var(--secondary); }
        .container { max-width: 900px; margin: 30px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1 { color: var(--primary); border-bottom: 2px solid var(--secondary); padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: var(--secondary); color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        .btn { display: inline-block; padding: 10px 20px; background: var(--secondary); color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
        .btn:hover { background: var(--primary); }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
    </style>
</head>
<body>

    <nav>
        <a href="/">Accueil</a>
        <a href="/films">Films</a>
        <a href="/recommandation">Recommander</a>
    </nav>

    <div class="container">
        @yield('content') </div>

    <footer style="text-align: center; margin-top: 50px; color: #888;">
        TP 1
    </footer>

</body>
</html>
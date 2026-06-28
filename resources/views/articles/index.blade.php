<!DOCTYPE html>
<html>
Université Sidi Mohamed Ben Abdellah
Ecole Nationale des Sciences Appliquées de Fès
Filière DLA / 2ème année
Année universitaire 2025-2026
Laravel
2

<head>
    <title>Liste des articles</title>
</head>

<body>
    <h1>Liste des articles</h1>
    <ul>
        @foreach ($articles as $index => $article)
            <li>
                <a href="/articles/{{ $index + 1 }}">{{ $article }}</a>
            </li>
        @endforeach
    </ul>
</body>

</html>
3. Créez un fichier show.blade.php dans resources/views/articles :
<!DOCTYPE html>
<html>

<head>
    <title>Détails de l'article</title>
</head>

<body>
    <h1>Détails de l'article</h1>
    <p>{{ $article }}</p>
    <a href="/">Retour à la liste</a>
</body>

</html>

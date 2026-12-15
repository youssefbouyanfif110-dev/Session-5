<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Blog</title>
</head>
<body>

    <h1>Mon Blog Personnel</h1>

    <h2>Catégories</h2>

    <?php foreach ($categories as $categorie): ?>
        <p>
            <?= htmlspecialchars($categorie['libelle']) ?>
        </p>
    <?php endforeach; ?>

    <h2>Derniers articles</h2>

    <?php foreach ($articles as $article): ?>
        <article>
            <h3>
                <?= htmlspecialchars($article['titre']) ?>
            </h3>

            <p>
                <?= htmlspecialchars($article['contenu']) ?>
            </p>

            <p>
                Catégorie :
                <?= htmlspecialchars($article['categorie_libelle']) ?>
            </p>

            <p>
                Date :
                <?= htmlspecialchars($article['date_creation']) ?>
            </p>
        </article>
    <?php endforeach; ?>

</body>
</html>
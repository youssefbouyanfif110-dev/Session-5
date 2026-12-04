<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Blog</title>
</head>
<body>

    <h1>Bienvenue sur mon Blog</h1>

    <h2>Catégories</h2>

    <?php foreach ($categories as $categorie): ?>
        <button>
            <?= $categorie['libelle'] ?>
        </button>
    <?php endforeach; ?>

    <h2>Derniers articles</h2>

    <?php foreach ($articles as $article): ?>
        <div>
            <h3><?= $article['titre'] ?></h3>
            <p><?= $article['categorie'] ?></p>
        </div>
    <?php endforeach; ?>

</body>
</html>
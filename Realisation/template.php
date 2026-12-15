
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookSwap - Livres</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div class="logo">BookSwap</div>

        <nav>
            <a href="#">Accueil</a>
            <a href="index.php" class="active">Livres</a>
            <a href="#">Échanges</a>
            <a href="#">À propos</a>
            <a href="#" class="btn-login">Se connecter</a>
        </nav>
    </header>

    <main class="livres">
        <h1>Tous les livres disponibles</h1>

        <div class="livres-grid">

            <?php if (empty($books)): ?>
                <p>Aucun livre disponible pour le moment.</p>
            <?php else: ?>

                <?php foreach ($books as $book): ?>

                    <article class="livre-card">

                        <img
                            src="<?= htmlspecialchars($book['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <div class="livre-info">

                            <span class="categorie">
                                <?= htmlspecialchars($book['category'], ENT_QUOTES, 'UTF-8') ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <p class="auteur">
                                <?= htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <p class="description">
                                <?= htmlspecialchars($book['description'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <p class="etat">
                                <?= htmlspecialchars($book['status'], ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <a href="#" class="details-link">Voir détails →</a>

                        </div>
                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>
    </main>

    <footer>
        <p>© 2026 BookSwap — Un livre à la fois, continuez à voyager.</p>
    </footer>

</body>
</html>

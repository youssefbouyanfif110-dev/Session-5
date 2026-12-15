# Découpage du Sprint 5

## Mission globale

Créer une page PHP modulaire qui charge une liste d’articles stockée dans un tableau et l’affiche proprement dans la page d’accueil.

## Plan des sous-tâches

| Étape | Action | Fichier cible | Condition de validation |
|---|---|---|---|
| 1 | Déclarer un tableau contenant 3 articles | `data/articles.php` | Le fichier contient un tableau `$articles` avec 3 articles valides. |
| 2 | Créer une fonction qui formate un article en HTML | `includes/functions.php` | La fonction reçoit un article et retourne son HTML. |
| 3 | Inclure les données et afficher les articles avec `foreach` | `index.php` | La boucle parcourt les 3 articles sans erreur. |
| 4 | Tester l'affichage dans le navigateur | Navigateur Web | Les 3 articles apparaissent avec leur titre et leur résumé. |

## Vérification finale

La dernière étape est consacrée à la recette visuelle. Elle permet de vérifier que les trois articles s'affichent correctement et qu'aucune erreur PHP n'apparaît.
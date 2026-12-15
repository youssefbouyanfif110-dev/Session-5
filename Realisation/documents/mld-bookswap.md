# MLD – BookSwap

## 1. Entités

### CATEGORIE
- **id_categorie** : Identifiant de la catégorie (PK)
- libelle : Nom de la catégorie

### LIVRE
- **id_livre** : Identifiant du livre (PK)
- titre : Titre du livre
- auteur : Auteur du livre
- description : Description du livre
- image : Chemin de l'image
- statut : État du livre
- #id_categorie : Identifiant de la catégorie (FK)

## 2. Relations

- Une catégorie peut contenir plusieurs livres.
- Un livre appartient à une seule catégorie.

## 3. Schéma relationnel

```text
CATEGORIE (
    id_categorie,
    libelle
)

LIVRE (
    id_livre,
    titre,
    auteur,
    description,
    image,
    statut,
    #id_categorie
)
```

## 4. Clés

- PK : Clé primaire.
- FK : Clé étrangère.
- `#id_categorie` dans LIVRE référence `id_categorie` dans CATEGORIE.

## 5. Remarque

Ce MLD est construit à partir des données présentes dans le fichier `index.php` de BookSwap.
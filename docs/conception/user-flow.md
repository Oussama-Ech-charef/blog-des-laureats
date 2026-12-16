# User Flow : Page d’accueil du Blog des Lauréats

## 1. Acteurs et objectifs

- **Youssef, apprenant :** trouver et lire des expériences utiles pour préparer son insertion professionnelle.
- **Sara, lauréate :** accéder à son espace pour gérer ses contributions.
- **Visiteur :** découvrir les articles et les profils des lauréats.

Ces parcours s’appuient sur les [personas du projet](../analyse/personas.md). Les besoins décrits sont des hypothèses à confirmer auprès des utilisateurs.

## 2. Diagramme du parcours

```mermaid
flowchart TD
    A[Arrivée sur l'accueil /] --> B{Page chargée ?}
    B -- Oui --> C[Afficher la navigation et la Hero Section]
    B -- Non --> X[Afficher une erreur et proposer de réessayer]
    X --> A

    C --> D{Action depuis la navigation}
    D -- Espace Lauréat --> L[Ouvrir /login]
    D -- Explorer les articles --> E[Afficher filtres, recherche et articles]

    E --> F{Choix de l'utilisateur}
    F -- Catégorie --> G[Appliquer le filtre de catégorie]
    F -- Recherche --> H[Rechercher par mot-clé]
    F -- Parcourir --> I[Afficher les cartes d'articles]
    G --> J{Des articles correspondent ?}
    H --> J
    J -- Non --> K[Afficher l'état vide et l'action Réinitialiser]
    K --> E
    J -- Oui --> I

    I --> M{Action sur un résultat}
    M -- Lire l'article --> N[Ouvrir la lecture rapide ou la fiche article]
    M -- Voir l'auteur --> O[Ouvrir la fiche du lauréat]
    M -- Changer de page --> P[Afficher la page d'articles suivante ou précédente]
    P --> I
```

## 3. Étapes du parcours

1. **Navigation (Navbar) :** depuis l’accueil, le visiteur peut aller vers les articles ou choisir « Espace Lauréat », qui mène à `/login`.
2. **Hero Section :** le titre et le texte de présentation expliquent le rôle du Blog. Le bouton d’exploration amène le visiteur aux articles.
3. **Filtres et recherche :** l’utilisateur peut choisir une catégorie ou saisir un mot-clé pour retrouver des articles.
4. **Cartes d’articles :** elles présentent les informations utiles pour choisir un article et identifier son auteur. L’utilisateur peut ouvrir l’article ou la fiche du lauréat.
5. **Pagination :** si les résultats sont répartis sur plusieurs pages, l’utilisateur peut parcourir les pages disponibles.

## 4. Cas particuliers

- **Aucun résultat :** afficher un message clair et une action pour réinitialiser les filtres ou la recherche.
- **Mobile :** adapter la navigation, les filtres et les cartes à la largeur de l’écran ; permettre de parcourir les filtres sans qu’ils débordent de la page.
- **Erreur de chargement :** expliquer que la page n’a pas pu être chargée et proposer de réessayer.
- **Filtres et pagination :** après un changement de filtre ou de recherche, afficher les résultats correspondants et revenir à leur première page.

Les catégories, le contenu exact des cartes et le comportement de lecture rapide sont à préciser pendant la conception détaillée.

# Revue du Sprint 0

## 1. Informations

- **Sprint :** Sprint 0 — préparation du projet et maquette d'accueil.
- **Date :** 2026-12-09.
- **Participants :** Product Owner, Scrum Master et Lead Tech.
- **But :** montrer le travail et décider si l'équipe peut commencer le Sprint 1.

## 2. Présentation de la maquette

La maquette est une première image du site. Voici le [prototype](../docs/conception/maquettes/index.html) et le [parcours utilisateur](../docs/conception/user-flow.md).

- La page d'accueil et le menu s'affichent.
- Le choix d'une catégorie change la liste des articles. Le bouton « Tous » montre tous les articles.
- La recherche montre les articles qui correspondent aux mots écrits.
- Un clic sur un article ouvre une fenêtre. On peut la fermer.
- Sur un écran de 375 px, les articles sont sur une colonne et le menu du téléphone s'ouvre.

**Résultat :** les cinq essais sont réussis.

**Remarque du Product Owner :** le site public et l'espace des auteurs sont séparés. Au Sprint 1, il faut créer une page pour lire un article et afficher une erreur 404 si l'article n'existe pas.

## 3. Travail présenté

- **Projet et outils :** [note de cadrage](../docs/cadrage/note-cadrage.md) et [stack technique](../docs/cadrage/stack-technique.md) — acceptés.
- **Utilisateurs et buts :** [carte d'empathie](../docs/analyse/empathie.md), [personas](../docs/analyse/personas.md) et [vision produit](../docs/produit/vision-produit.md) — acceptés.
- **Liste des travaux :** [Product Backlog](../scrum/product-backlog.md), avec les histoires US-01 à US-12 — accepté.
- **Design du site :** [parcours utilisateur](../docs/conception/user-flow.md), [guide de style](../docs/conception/ui-kit.md) et maquette — acceptés.
- **Application :** la page `/hello` et son test sont dans `src/`.
- **Tests vérifiés le 2026-12-18 :** PHP 8.5.10, Laravel 13.48.0. La commande `php artisan test` réussit : 3 tests, 6 vérifications.

## 4. Décision

- **Décision : GO** (oui, on peut continuer).
- Le Product Owner accepte le travail du Sprint 0.
- Au Sprint 1, l'équipe va créer la page d'un article et gérer l'erreur 404.
